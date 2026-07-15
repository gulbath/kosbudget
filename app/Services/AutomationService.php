<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\CheckBillsJob;
use App\Jobs\CheckBudgetWarningJob;
use App\Jobs\CheckFinancialGoalsJob;
use App\Jobs\CheckWalletLowBalanceJob;
use App\Jobs\UpdateFinancialHealthJob;
use App\Jobs\GenerateInsightJob;
use App\Jobs\RefreshDashboardCacheJob;
use App\Jobs\CleanupOldNotificationJob;
use App\Jobs\GenerateMonthlyReviewJob;
use App\Jobs\ResetMonthlyBudgetJob;
use App\Jobs\GenerateBudgetRecommendationJob;
use App\Jobs\ArchiveOldStatisticsJob;
use App\Jobs\MonthlyFinancialReportJob;
use App\Jobs\MonthlyInsightJob;
use App\Jobs\WeeklyFinancialSummaryJob;
use App\Jobs\WeeklyBudgetReviewJob;
use App\Jobs\WeeklyGoalReviewJob;
use App\Jobs\WeeklyCleanupJob;
use App\Jobs\YearlyReportJob;
use App\Jobs\YearlyArchiveJob;
use App\Jobs\FinancialSummaryJob;
use App\Jobs\GoalAchievementSummaryJob;
use Illuminate\Support\Facades\Log;

class AutomationService
{
    public function runDailyTasks(): void
    {
        // Execute Recurring Transactions
        dispatch(new \App\Jobs\ExecuteRecurringTransactionsJob());

        Log::info('AutomationService: Mulai menjalankan Daily Tasks.');
        
        // Dispatch jobs
        dispatch(new CheckBillsJob());
        dispatch(new CheckBudgetWarningJob());
        dispatch(new CheckFinancialGoalsJob());
        dispatch(new CheckWalletLowBalanceJob());
        dispatch(new UpdateFinancialHealthJob());
        dispatch(new GenerateInsightJob());
        
        // CreateNotificationsJob is omitted because notifications are created implicitly by other jobs
        // RefreshDashboardCacheJob
        dispatch(new RefreshDashboardCacheJob());
        
        Log::info('AutomationService: Selesai mendelegasikan Daily Tasks.');
    }

    public function runWeeklyTasks(): void
    {
        Log::info('AutomationService: Mulai menjalankan Weekly Tasks.');
        
        dispatch(new WeeklyFinancialSummaryJob());
        dispatch(new WeeklyBudgetReviewJob());
        dispatch(new WeeklyGoalReviewJob());
        dispatch(new WeeklyCleanupJob());
        
        // Include old notifications cleanup
        dispatch(new CleanupOldNotificationJob());
        
        Log::info('AutomationService: Selesai mendelegasikan Weekly Tasks.');
    }

    public function runMonthlyTasks(): void
    {
        Log::info('AutomationService: Mulai menjalankan Monthly Tasks.');
        
        dispatch(new GenerateMonthlyReviewJob());
        dispatch(new ResetMonthlyBudgetJob());
        dispatch(new GenerateBudgetRecommendationJob());
        dispatch(new ArchiveOldStatisticsJob());
        dispatch(new MonthlyFinancialReportJob());
        dispatch(new MonthlyInsightJob());
        
        Log::info('AutomationService: Selesai mendelegasikan Monthly Tasks.');
    }

    public function runYearlyTasks(): void
    {
        Log::info('AutomationService: Mulai menjalankan Yearly Tasks.');
        
        dispatch(new YearlyReportJob());
        dispatch(new YearlyArchiveJob());
        dispatch(new FinancialSummaryJob());
        dispatch(new GoalAchievementSummaryJob());
        
        Log::info('AutomationService: Selesai mendelegasikan Yearly Tasks.');
    }

    public function runManualTasks(array $tasks): void
    {
        Log::info('AutomationService: Menjalankan tugas manual.', $tasks);
        
        foreach ($tasks as $task) {
            switch ($task) {
                case 'daily':
                    $this->runDailyTasks();
                    break;
                case 'weekly':
                    $this->runWeeklyTasks();
                    break;
                case 'monthly':
                    $this->runMonthlyTasks();
                    break;
                case 'yearly':
                    $this->runYearlyTasks();
                    break;
                default:
                    Log::warning("AutomationService: Tugas tidak dikenali - {$task}");
                    break;
            }
        }
    }
}

