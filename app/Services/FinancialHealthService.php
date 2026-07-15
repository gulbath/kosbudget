<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\Income;
use App\Models\Expense;
use App\Models\Budget;
use App\Models\FinancialGoal;
use App\Models\Bill;

class FinancialHealthService
{
    public function calculateScore(int $userId): array
    {
        $score = 0;
        $factors = [];

        // 1. Saldo Positif (+20)
        $totalBalance = Wallet::where('user_id', $userId)->sum('current_balance');
        if ($totalBalance > 0) {
            $score += 20;
            $factors[] = 'Saldo dompet positif (+20)';
        } else {
            $factors[] = 'Saldo dompet 0 atau negatif (0)';
        }

        // 2. Cash Flow Positif (+30)
        $month = now()->format('Y-m');
        $totalIncome = Income::where('user_id', $userId)->where('transaction_date', 'like', $month.'%')->sum('amount');
        $totalExpense = Expense::where('user_id', $userId)->where('transaction_date', 'like', $month.'%')->sum('amount');
        if ($totalIncome > 0 && $totalExpense < $totalIncome) {
            $score += 30;
            $factors[] = 'Pemasukan lebih besar dari pengeluaran (+30)';
        } else {
            $factors[] = 'Pengeluaran melebihi/sama dengan pemasukan (0)';
        }

        // 3. Kepatuhan Budget (+20)
        $budgets = Budget::where('user_id', $userId)->where('month', $month)->get();
        if ($budgets->isNotEmpty()) {
            $overBudgetCount = 0;
            foreach ($budgets as $budget) {
                if ($budget->spent_amount > $budget->amount) {
                    $overBudgetCount++;
                }
            }
            if ($overBudgetCount === 0) {
                $score += 20;
                $factors[] = 'Tidak ada budget yang terlampaui (+20)';
            } else {
                $score += 10;
                $factors[] = "Ada {$overBudgetCount} budget yang terlampaui (+10)";
            }
        } else {
            $factors[] = 'Belum ada budget untuk bulan ini (0)';
        }

        // 4. Bills Terbayar (+15)
        $dueBills = Bill::where('user_id', $userId)->where('next_due_date', '<', now())->where('status', 'active')->count();
        if ($dueBills === 0) {
            $score += 15;
            $factors[] = 'Tidak ada tagihan jatuh tempo yang terlewat (+15)';
        } else {
            $factors[] = "Ada {$dueBills} tagihan menunggak (0)";
        }

        // 5. Progress Financial Goals (+15)
        $activeGoals = FinancialGoal::where('user_id', $userId)->where('status', 'active')->get();
        if ($activeGoals->isNotEmpty()) {
            $score += 15;
            $factors[] = 'Memiliki tujuan keuangan aktif (+15)';
        } else {
            $factors[] = 'Belum memiliki tujuan keuangan aktif (0)';
        }

        $status = 'Needs Improvement';
        if ($score >= 80) $status = 'Excellent';
        elseif ($score >= 60) $status = 'Good';
        elseif ($score >= 40) $status = 'Fair';

        return [
            'score' => $score,
            'status' => $status,
            'factors' => $factors
        ];
    }
}
