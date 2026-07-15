<?php

namespace App\Services;

class MonthlyReviewService
{
    public function __construct(
        protected CashFlowService $cashFlowService,
        protected BudgetAnalysisService $budgetAnalysisService,
        protected GoalProjectionService $goalProjectionService
    ) {}

    public function generateReview(int $userId, string $month): array
    {
        $cashFlow = $this->cashFlowService->getMonthlyCashFlow($userId, $month);
        $budget = $this->budgetAnalysisService->getBudgetSummary($userId, $month);
        $goals = $this->goalProjectionService->getGoalsProgress($userId);

        $score = 0;
        if ($cashFlow['is_positive']) $score += 40;
        if ($budget['usage_percentage'] <= 100 && $budget['usage_percentage'] > 0) $score += 30;
        $score += min(30, $goals['average_progress'] * 0.3);

        return [
            'month' => $month,
            'cash_flow' => $cashFlow,
            'budget' => $budget,
            'goals_snapshot' => $goals,
            'performance_score' => $score
        ];
    }
}
