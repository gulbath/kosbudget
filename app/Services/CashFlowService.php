<?php

namespace App\Services;

use App\Models\Income;
use App\Models\Expense;
use Carbon\Carbon;

class CashFlowService
{
    public function getMonthlyCashFlow(int $userId, string $month = null): array
    {
        $month = $month ?? now()->format('Y-m');
        
        $totalIncome = Income::where('user_id', $userId)->where('transaction_date', 'like', $month.'%')->sum('amount');
        $totalExpense = Expense::where('user_id', $userId)->where('transaction_date', 'like', $month.'%')->sum('amount');
        
        return [
            'income' => $totalIncome,
            'expense' => $totalExpense,
            'net' => $totalIncome - $totalExpense,
            'is_positive' => $totalIncome >= $totalExpense,
            'savings_rate' => $totalIncome > 0 ? (float) (($totalIncome - $totalExpense) / $totalIncome * 100) : 0
        ];
    }
}
