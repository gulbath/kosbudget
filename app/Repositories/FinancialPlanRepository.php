<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\FinancialPlan;
use Illuminate\Pagination\LengthAwarePaginator;

class FinancialPlanRepository
{
    public function getPaginated(int $userId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = FinancialPlan::with(['budgetAllocations.category'])
            ->where('user_id', $userId)
            ->orderByDesc('year')
            ->orderByDesc('month');

        return $query->paginate($perPage)->withQueryString();
    }

    public function findByIdAndUser(int $id, int $userId): ?FinancialPlan
    {
        return FinancialPlan::with(['budgetAllocations.category'])
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();
    }

    public function findActiveByMonthYear(int $userId, int $month, int $year): ?FinancialPlan
    {
        return FinancialPlan::with(['budgetAllocations'])
            ->where('user_id', $userId)
            ->where('month', $month)
            ->where('year', $year)
            ->whereIn('status', ['active', 'draft'])
            ->first();
    }

    public function create(array $data): FinancialPlan
    {
        return FinancialPlan::create($data);
    }

    public function update(FinancialPlan $plan, array $data): bool
    {
        return $plan->update($data);
    }

    public function delete(FinancialPlan $plan): bool
    {
        return $plan->delete();
    }
}
