<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Budget;
use Illuminate\Support\Collection;

/**
 * Class BudgetService
 *
 * Handles business logic for budgets.
 *
 * @package App\Services
 */
class BudgetService
{
    /**
     * Get all budgets.
     *
     * @return Collection<int, Budget>
     */
    public function getBudgets(): Collection
    {
        return new Collection();
    }

    /**
     * Store a new budget.
     *
     * @param array<string, mixed> $data
     * @return Budget
     */
    public function storeBudget(array $data): Budget
    {
        return new Budget();
    }

    /**
     * Update an existing budget.
     *
     * @param Budget $budget
     * @param array<string, mixed> $data
     * @return Budget
     */
    public function updateBudget(Budget $budget, array $data): Budget
    {
        return $budget;
    }

    /**
     * Delete a budget.
     *
     * @param Budget $budget
     * @return bool
     */
    public function deleteBudget(Budget $budget): bool
    {
        return true;
    }
}
