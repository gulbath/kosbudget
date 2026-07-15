<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\RecurringTransaction;
use App\Models\RecurringTransactionLog;
use Illuminate\Pagination\LengthAwarePaginator;

class RecurringTransactionRepository
{
    public function getPaginated(int $userId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = RecurringTransaction::where('user_id', $userId)->with(['category', 'wallet']);

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }
        
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('next_run_at', 'asc')->paginate($perPage);
    }

    public function findByIdAndUser(int $id, int $userId): ?RecurringTransaction
    {
        return RecurringTransaction::where('id', $id)
            ->where('user_id', $userId)
            ->with(['category', 'wallet', 'logs' => function($q) {
                $q->orderBy('executed_at', 'desc')->take(10);
            }])
            ->first();
    }

    public function create(array $data): RecurringTransaction
    {
        return RecurringTransaction::create($data);
    }

    public function update(RecurringTransaction $transaction, array $data): bool
    {
        return $transaction->update($data);
    }

    public function delete(RecurringTransaction $transaction): bool
    {
        return $transaction->delete();
    }
    
    public function logExecution(RecurringTransaction $transaction, string $status, string $message, ?int $referenceId = null): void
    {
        RecurringTransactionLog::create([
            'recurring_transaction_id' => $transaction->id,
            'transaction_type' => ucfirst($transaction->type),
            'reference_id' => $referenceId,
            'executed_at' => now(),
            'status' => $status,
            'message' => $message
        ]);
    }
    
    public function getDueTransactions(): \Illuminate\Database\Eloquent\Collection
    {
        return RecurringTransaction::where('status', 'active')
            ->where('next_run_at', '<=', now())
            ->where('auto_execute', true)
            ->get();
    }
}
