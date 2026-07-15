<?php

namespace App\Services;

class InsightService
{
    public function __construct(
        protected CashFlowService $cashFlowService,
        protected BudgetAnalysisService $budgetAnalysisService,
        protected GoalProjectionService $goalProjectionService,
        protected FinancialHealthService $healthService
    ) {}

    public function generateInsights(int $userId): array
    {
        $insights = [];
        
        $cashFlow = $this->cashFlowService->getMonthlyCashFlow($userId);
        if (!$cashFlow['is_positive']) {
            $insights[] = [
                'type' => 'danger',
                'icon' => 'fas fa-exclamation-circle',
                'title' => 'Cash Flow Negatif',
                'message' => 'Pengeluaran Anda bulan ini lebih besar dari pemasukan. Evaluasi pengeluaran yang tidak perlu.'
            ];
        } elseif ($cashFlow['savings_rate'] < 10 && $cashFlow['income'] > 0) {
            $insights[] = [
                'type' => 'warning',
                'icon' => 'fas fa-piggy-bank',
                'title' => 'Tingkat Tabungan Rendah',
                'message' => 'Anda hanya menyimpan sebagian kecil dari pendapatan bulan ini. Usahakan minimal menabung 20%.'
            ];
        } else {
            $insights[] = [
                'type' => 'success',
                'icon' => 'fas fa-check-circle',
                'title' => 'Keuangan Terkontrol',
                'message' => 'Bagus! Cash flow Anda bulan ini terpantau positif.'
            ];
        }

        $budgetSummary = $this->budgetAnalysisService->getBudgetSummary($userId);
        foreach ($budgetSummary['warnings'] as $warning) {
            $insights[] = [
                'type' => $warning['type'],
                'icon' => 'fas fa-wallet',
                'title' => 'Peringatan Budget',
                'message' => $warning['message']
            ];
        }

        $goals = $this->goalProjectionService->getGoalsProgress($userId);
        if ($goals['behind_count'] > 0) {
            $insights[] = [
                'type' => 'warning',
                'icon' => 'fas fa-bullseye',
                'title' => 'Tujuan Keuangan Melambat',
                'message' => "Ada {$goals['behind_count']} tujuan keuangan yang meleset dari proyeksi waktu."
            ];
        }

        return $insights;
    }
}
