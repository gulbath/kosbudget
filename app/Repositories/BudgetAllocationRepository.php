<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\BudgetAllocation;

class BudgetAllocationRepository
{
    public function create(array $data): BudgetAllocation
    {
        return BudgetAllocation::create($data);
    }

    public function update(BudgetAllocation $allocation, array $data): bool
    {
        return $allocation->update($data);
    }

    public function delete(BudgetAllocation $allocation): bool
    {
        return $allocation->delete();
    }

    public function deleteByPlanId(int $planId): bool
    {
        return (bool) BudgetAllocation::where('financial_plan_id', $planId)->delete();
    }
}
