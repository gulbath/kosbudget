<?php

namespace App\Services;

use App\Models\Budget;

class BudgetAnalysisService
{
    public function getBudgetSummary(int $userId, string $month = null): array
    {
        $month = $month ?? now()->format('Y-m');
        $budgets = Budget::where('user_id', $userId)->where('month', $month)->with('category')->get();
        
        $totalBudget = 0;
        $totalSpent = 0;
        $warnings = [];

        foreach ($budgets as $budget) {
            $totalBudget += $budget->amount;
            $totalSpent += $budget->spent_amount;
            
            $usagePercentage = $budget->amount > 0 ? ($budget->spent_amount / $budget->amount) * 100 : 0;
            
            if ($usagePercentage >= 90 && $usagePercentage <= 100) {
                $warnings[] = [
                    'category' => $budget->category->name,
                    'message' => "Budget {$budget->category->name} hampir habis ($usagePercentage%).",
                    'type' => 'warning'
                ];
            } elseif ($usagePercentage > 100) {
                $warnings[] = [
                    'category' => $budget->category->name,
                    'message' => "Budget {$budget->category->name} terlampaui!",
                    'type' => 'danger'
                ];
            }
        }

        return [
            'total_budget' => $totalBudget,
            'total_spent' => $totalSpent,
            'remaining' => $totalBudget - $totalSpent,
            'usage_percentage' => $totalBudget > 0 ? ($totalSpent / $totalBudget) * 100 : 0,
            'warnings' => $warnings,
            'budgets' => $budgets
        ];
    }
}
