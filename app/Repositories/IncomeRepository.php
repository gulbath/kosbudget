<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Income;
use Illuminate\Pagination\LengthAwarePaginator;

class IncomeRepository
{
    public function getPaginated(int $userId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Income::with(['wallet', 'category'])
            ->where('user_id', $userId)
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at');

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('note', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('tag', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (!empty($filters['wallet_id'])) {
            $query->where('wallet_id', $filters['wallet_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        
        if (!empty($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }
        
        if (!empty($filters['date_from'])) {
            $query->whereDate('transaction_date', '>=', $filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $query->whereDate('transaction_date', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findByIdAndUser(int $id, int $userId): ?Income
    {
        return Income::where('id', $id)->where('user_id', $userId)->first();
    }

    public function create(array $data): Income
    {
        return Income::create($data);
    }

    public function update(Income $income, array $data): bool
    {
        return $income->update($data);
    }

    public function delete(Income $income): bool
    {
        return $income->delete();
    }
}
