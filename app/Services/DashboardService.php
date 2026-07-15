<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\Bill;
use App\Models\Notification;
use App\Models\ActivityLog;

class DashboardService
{
    public function __construct(
        protected FinancialHealthService $healthService,
        protected CashFlowService $cashFlowService,
        protected BudgetAnalysisService $budgetAnalysisService,
        protected GoalProjectionService $goalProjectionService,
        protected InsightService $insightService
    ) {}

    public function getDashboardData(int $userId): array
    {
        $month = now()->format('Y-m');
        
        // Overview Metrics
        $totalBalance = Wallet::where('user_id', $userId)->sum('current_balance');
        $cashFlow = $this->cashFlowService->getMonthlyCashFlow($userId, $month);
        $health = $this->healthService->calculateScore($userId);
        
        // Centers
        $budget = $this->budgetAnalysisService->getBudgetSummary($userId, $month);
        $goals = $this->goalProjectionService->getGoalsProgress($userId);
        
        // Bills & Notifications
        $unpaidBills = Bill::where('user_id', $userId)->where('status', 'active')->where('next_due_date', '<=', now()->addDays(7))->orderBy('next_due_date', 'asc')->get();
        $unreadNotifications = Notification::where('user_id', $userId)->where('is_read', false)->count();

        // Insights
        $insights = $this->insightService->generateInsights($userId);

        // Timeline (Recent Activities)
        $timeline = ActivityLog::where('user_id', $userId)->latest()->take(20)->get();

        return compact(
            'totalBalance',
            'cashFlow',
            'health',
            'budget',
            'goals',
            'unpaidBills',
            'unreadNotifications',
            'insights',
            'timeline'
        );
    }
}
