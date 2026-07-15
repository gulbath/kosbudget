<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\RecurringTransaction;
use App\Repositories\RecurringTransactionRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Events\RecurringTransactionCreated;
use App\Events\RecurringTransactionExecuted;
use App\Events\RecurringTransactionPaused;
use App\Events\RecurringTransactionResumed;
use App\Events\RecurringTransactionUpdated;
use App\Events\RecurringTransactionDeleted;

class RecurringTransactionService
{
    public function __construct(
        protected RecurringTransactionRepository $repository,
        protected IncomeService $incomeService,
        protected ExpenseService $expenseService,
        protected NotificationService $notificationService
    ) {}

    public function getPaginated(int $userId, array $filters = [])
    {
        return $this->repository->getPaginated($userId, $filters);
    }

    public function getTransaction(int $id, int $userId): RecurringTransaction
    {
        $transaction = $this->repository->findByIdAndUser($id, $userId);
        if (!$transaction) {
            throw new Exception("Transaksi berulang tidak ditemukan.");
        }
        return $transaction;
    }

    public function calculateNextRun(string $frequency, int $interval, Carbon $from = null): Carbon
    {
        $date = $from ? $from->copy() : now()->startOfDay();
        
        return match ($frequency) {
            'daily' => $date->addDays($interval),
            'weekly' => $date->addWeeks($interval),
            'monthly' => $date->addMonths($interval),
            'quarterly' => $date->addMonths(3 * $interval),
            'yearly' => $date->addYears($interval),
            'custom' => $date->addDays($interval), // assuming custom interval is in days
            default => $date->addMonths($interval)
        };
    }

    public function create(int $userId, array $data): RecurringTransaction
    {
        $data['user_id'] = $userId;
        $data['next_run_at'] = Carbon::parse($data['start_date'])->startOfDay();
        
        DB::beginTransaction();
        try {
            $transaction = $this->repository->create($data);
            RecurringTransactionCreated::dispatch($userId, $transaction, null, $transaction->toArray());
            DB::commit();
            return $transaction;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(int $id, int $userId, array $data): RecurringTransaction
    {
        $transaction = $this->getTransaction($id, $userId);
        
        DB::beginTransaction();
        try {
            $oldData = $transaction->toArray();
            
            // Recalculate next run if frequency or start_date changed
            if (isset($data['frequency']) && $data['frequency'] !== $transaction->frequency) {
                // simple recalculation
                if ($transaction->last_run_at) {
                    $data['next_run_at'] = $this->calculateNextRun($data['frequency'], $data['interval_value'] ?? $transaction->interval_value, Carbon::parse($transaction->last_run_at));
                } else {
                    $data['next_run_at'] = Carbon::parse($data['start_date'] ?? $transaction->start_date)->startOfDay();
                }
            }

            $this->repository->update($transaction, $data);
            $transaction->refresh();
            
            RecurringTransactionUpdated::dispatch($userId, $transaction, $oldData, $transaction->toArray());
            DB::commit();
            return $transaction;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(int $id, int $userId): bool
    {
        $transaction = $this->getTransaction($id, $userId);
        DB::beginTransaction();
        try {
            $oldData = $transaction->toArray();
            $result = $this->repository->delete($transaction);
            RecurringTransactionDeleted::dispatch($userId, $transaction, $oldData, null);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function pause(int $id, int $userId): RecurringTransaction
    {
        $transaction = $this->getTransaction($id, $userId);
        if ($transaction->status === 'paused') {
            return $transaction;
        }
        
        $oldData = $transaction->toArray();
        $this->repository->update($transaction, ['status' => 'paused']);
        $transaction->refresh();
        RecurringTransactionPaused::dispatch($userId, $transaction, $oldData, $transaction->toArray());
        return $transaction;
    }

    public function resume(int $id, int $userId): RecurringTransaction
    {
        $transaction = $this->getTransaction($id, $userId);
        if ($transaction->status === 'active') {
            return $transaction;
        }
        
        $oldData = $transaction->toArray();
        $this->repository->update($transaction, ['status' => 'active']);
        $transaction->refresh();
        RecurringTransactionResumed::dispatch($userId, $transaction, $oldData, $transaction->toArray());
        return $transaction;
    }

    public function executeNow(int $id, int $userId): void
    {
        $transaction = $this->getTransaction($id, $userId);
        if ($transaction->status !== 'active') {
            throw new Exception("Hanya transaksi aktif yang dapat dieksekusi.");
        }
        
        $this->execute($transaction);
    }

    public function execute(RecurringTransaction $transaction): void
    {
        DB::beginTransaction();
        try {
            $referenceId = null;
            if ($transaction->type === 'income') {
                $income = $this->incomeService->create($transaction->user_id, [
                    'wallet_id' => $transaction->wallet_id,
                    'category_id' => $transaction->category_id,
                    'amount' => $transaction->amount,
                    'transaction_date' => now()->format('Y-m-d'),
                    'payment_method' => 'other',
                    'note' => $transaction->note ?? "Auto Income: {$transaction->title}"
                ]);
                $referenceId = $income->id;
            } else {
                $expense = $this->expenseService->create($transaction->user_id, [
                    'wallet_id' => $transaction->wallet_id,
                    'category_id' => $transaction->category_id,
                    'amount' => $transaction->amount,
                    'transaction_date' => now()->format('Y-m-d'),
                    'payment_method' => 'other',
                    'note' => $transaction->note ?? "Auto Expense: {$transaction->title}"
                ]);
                $referenceId = $expense->id;
            }

            // Update Transaction state
            $nextRun = $this->calculateNextRun($transaction->frequency, $transaction->interval_value);
            $executedCount = $transaction->executed_count + 1;
            
            $status = $transaction->status;
            if ($transaction->max_occurrences && $executedCount >= $transaction->max_occurrences) {
                $status = 'completed';
            }
            if ($transaction->end_date && $nextRun->format('Y-m-d') > $transaction->end_date) {
                $status = 'completed';
            }

            $this->repository->update($transaction, [
                'executed_count' => $executedCount,
                'last_run_at' => now(),
                'next_run_at' => $nextRun,
                'status' => $status
            ]);
            
            $this->repository->logExecution($transaction, 'success', 'Executed successfully', $referenceId);
            
            RecurringTransactionExecuted::dispatch($transaction->user_id, $transaction, null, $transaction->toArray());
            
            // Notify user
            $this->notificationService->create(
                $transaction->user_id,
                'recurring',
                'Transaksi Berulang Berhasil',
                "Transaksi {$transaction->title} sebesar Rp " . number_format((float)$transaction->amount, 0, ',', '.') . " berhasil dieksekusi.",
                'fas fa-sync',
                'success',
                route('recurring_transactions.show', $transaction->id)
            );

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->repository->logExecution($transaction, 'failed', $e->getMessage());
            
            $this->notificationService->create(
                $transaction->user_id,
                'recurring',
                'Gagal Menjalankan Transaksi Berulang',
                "Transaksi {$transaction->title} gagal dieksekusi: " . $e->getMessage(),
                'fas fa-exclamation-triangle',
                'danger',
                route('recurring_transactions.show', $transaction->id)
            );
            
            // Re-throw so job can log it
            throw $e;
        }
    }
}
