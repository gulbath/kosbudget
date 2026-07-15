<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\ExpenseRepository;
use App\Models\Expense;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Events\ExpenseCreated;
use App\Events\ExpenseUpdated;
use App\Events\ExpenseDeleted;

class ExpenseService
{
    public function __construct(
        protected ExpenseRepository $expenseRepository,
        protected WalletService $walletService
    ) {}

    public function getPaginated(int $userId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->expenseRepository->getPaginated($userId, $filters, $perPage);
    }

    public function getExpense(int $id, int $userId): Expense
    {
        $expense = $this->expenseRepository->findByIdAndUser($id, $userId);
        if (!$expense) {
            throw new Exception("Data pengeluaran tidak ditemukan.");
        }
        return $expense;
    }

    public function create(int $userId, array $data, ?UploadedFile $attachment = null): Expense
    {
        // Pengecekan saldo sebelum memulai transaksi
        $wallet = $this->walletService->getWallet((int)$data['wallet_id'], $userId);
        if ($wallet->current_balance < $data['amount']) {
            throw new Exception("Transaksi ditolak. Saldo dompet '{$wallet->name}' tidak mencukupi.");
        }

        $data['user_id'] = $userId;
        
        DB::beginTransaction();
        try {
            if ($attachment) {
                $data['attachment'] = $this->storeAttachment($attachment);
            }

            $expense = $this->expenseRepository->create($data);
            
            ExpenseCreated::dispatch($userId, $expense, null, $expense->toArray());
            
            DB::commit();
            return $expense;
        } catch (Exception $e) {
            DB::rollBack();
            if (isset($data['attachment'])) {
                $this->removeAttachment($data['attachment']);
            }
            throw $e;
        }
    }

    public function update(int $id, int $userId, array $data, ?UploadedFile $attachment = null): Expense
    {
        $expense = $this->getExpense($id, $userId);
        
        // Pengecekan Saldo
        // Jika dompet berubah atau nominal bertambah, pastikan saldo dompet cukup
        // Rumus sederhana: Saldo Dompet Baru + (Jika dompet sama, uang lama dikembalikan dulu) - uang baru
        $newWalletId = (int)$data['wallet_id'];
        $wallet = $this->walletService->getWallet($newWalletId, $userId);
        $amountDifference = (float)$data['amount'];
        
        if ($expense->wallet_id === $newWalletId) {
            $amountDifference = (float)$data['amount'] - (float)$expense->amount;
        }
        
        if ($amountDifference > 0 && $wallet->current_balance < $amountDifference) {
            throw new Exception("Transaksi ditolak. Saldo dompet '{$wallet->name}' tidak mencukupi untuk perubahan ini.");
        }
        
        DB::beginTransaction();
        try {
            $oldData = $expense->toArray();
            
            if ($attachment) {
                if ($expense->attachment) {
                    $this->removeAttachment($expense->attachment);
                }
                $data['attachment'] = $this->storeAttachment($attachment);
            }
            
            $this->expenseRepository->update($expense, $data);
            $expense->refresh();
            
            ExpenseUpdated::dispatch($userId, $expense, $oldData, $expense->toArray());
            
            DB::commit();
            return $expense;
        } catch (Exception $e) {
            DB::rollBack();
            if (isset($data['attachment']) && $data['attachment'] !== $expense->attachment) {
                $this->removeAttachment($data['attachment']);
            }
            throw $e;
        }
    }

    public function delete(int $id, int $userId): bool
    {
        $expense = $this->getExpense($id, $userId);
        
        DB::beginTransaction();
        try {
            if ($expense->attachment) {
                $this->removeAttachment($expense->attachment);
            }
            
            $oldData = $expense->toArray();
            $result = $this->expenseRepository->delete($expense);
            
            ExpenseDeleted::dispatch($userId, $expense, $oldData, null);
            
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function removeAttachmentOnly(int $id, int $userId): bool
    {
        $expense = $this->getExpense($id, $userId);
        if ($expense->attachment) {
            $this->removeAttachment($expense->attachment);
            $this->expenseRepository->update($expense, ['attachment' => null]);
            return true;
        }
        return false;
    }

    protected function storeAttachment(UploadedFile $file): string
    {
        return $file->store('expenses', 'public');
    }

    protected function removeAttachment(string $path): void
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
