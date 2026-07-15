<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\FinancialGoal;
use Illuminate\Pagination\LengthAwarePaginator;

class FinancialGoalRepository
{
    public function getPaginated(int $userId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = FinancialGoal::where('user_id', $userId)
            ->orderBy('status', 'asc') // active first, then completed, etc.
            ->orderBy('deadline', 'asc');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findByIdAndUser(int $id, int $userId): ?FinancialGoal
    {
        return FinancialGoal::where('id', $id)->where('user_id', $userId)->first();
    }

    public function create(array $data): FinancialGoal
    {
        return FinancialGoal::create($data);
    }

    public function update(FinancialGoal $goal, array $data): bool
    {
        return $goal->update($data);
    }

    public function delete(FinancialGoal $goal): bool
    {
        return $goal->delete();
    }
}
