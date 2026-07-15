<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Queue;
use App\Jobs\CheckBudgetWarningJob;
use App\Jobs\GenerateMonthlyReviewJob;
use App\Jobs\YearlyReportJob;
use App\Jobs\WeeklyFinancialSummaryJob;
use App\Services\AutomationService;
use Tests\TestCase;

class AutomationEngineTest extends TestCase
{
    public function test_automation_daily_command_dispatches_jobs()
    {
        Queue::fake();

        $this->artisan('automation:daily')->assertSuccessful();

        Queue::assertPushed(CheckBudgetWarningJob::class);
    }

    public function test_automation_weekly_command_dispatches_jobs()
    {
        Queue::fake();

        $this->artisan('automation:weekly')->assertSuccessful();

        Queue::assertPushed(WeeklyFinancialSummaryJob::class);
    }

    public function test_automation_monthly_command_dispatches_jobs()
    {
        Queue::fake();

        $this->artisan('automation:monthly')->assertSuccessful();

        Queue::assertPushed(GenerateMonthlyReviewJob::class);
    }

    public function test_automation_yearly_command_dispatches_jobs()
    {
        Queue::fake();

        $this->artisan('automation:yearly')->assertSuccessful();

        Queue::assertPushed(YearlyReportJob::class);
    }

    public function test_automation_manual_command_with_arguments()
    {
        Queue::fake();

        $this->artisan('automation:manual daily monthly')->assertSuccessful();

        Queue::assertPushed(CheckBudgetWarningJob::class);
        Queue::assertPushed(GenerateMonthlyReviewJob::class);
        
        // Ensure yearly is not pushed
        Queue::assertNotPushed(YearlyReportJob::class);
    }
}
