<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use App\Helpers\LogHelper;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Event::listen(\App\Events\RecurringTransactionCreated::class, [\App\Listeners\CreateActivityLogListener::class, 'handle']);
        Event::listen(\App\Events\RecurringTransactionUpdated::class, [\App\Listeners\CreateActivityLogListener::class, 'handle']);
        Event::listen(\App\Events\RecurringTransactionDeleted::class, [\App\Listeners\CreateActivityLogListener::class, 'handle']);
        Event::listen(\App\Events\RecurringTransactionExecuted::class, [\App\Listeners\CreateActivityLogListener::class, 'handle']);
        Event::listen(\App\Events\RecurringTransactionPaused::class, [\App\Listeners\CreateActivityLogListener::class, 'handle']);
        Event::listen(\App\Events\RecurringTransactionResumed::class, [\App\Listeners\CreateActivityLogListener::class, 'handle']);

        Event::listen(\App\Events\BillCreated::class, [\App\Listeners\CreateActivityLogListener::class, 'handle']);
        Event::listen(\App\Events\BillUpdated::class, [\App\Listeners\CreateActivityLogListener::class, 'handle']);
        Event::listen(\App\Events\BillPaid::class, [\App\Listeners\CreateActivityLogListener::class, 'handle']);
        Event::listen(\App\Events\BillPaid::class, [\App\Listeners\CreateNotificationListener::class, 'handle']);
        Event::listen(\App\Events\BillCancelled::class, [\App\Listeners\CreateActivityLogListener::class, 'handle']);
        // Auth Events (Native)
        Event::listen(Login::class, function ($event) {
            LogHelper::logActivity('Authentication', 'login', 'User berhasil login.');
        });
        Event::listen(Logout::class, function ($event) {
            LogHelper::logActivity('Authentication', 'logout', 'User berhasil logout.');
        });
        
        // EDA Mapping
        $eventsToMap = [
            \App\Events\IncomeCreated::class,
            \App\Events\IncomeUpdated::class,
            \App\Events\IncomeDeleted::class,
            \App\Events\ExpenseCreated::class,
            \App\Events\ExpenseUpdated::class,
            \App\Events\ExpenseDeleted::class,
            \App\Events\GoalContributionCreated::class,
            \App\Events\GoalContributionUpdated::class,
            \App\Events\GoalContributionDeleted::class,
        ];
        
        foreach ($eventsToMap as $eventClass) {
            Event::listen($eventClass, [\App\Listeners\UpdateWalletBalanceListener::class, 'handle']);
            Event::listen($eventClass, [\App\Listeners\UpdateBudgetAllocationListener::class, 'handle']);
            Event::listen($eventClass, [\App\Listeners\CreateActivityLogListener::class, 'handle']);
            Event::listen($eventClass, [\App\Listeners\CreateNotificationListener::class, 'handle']);
            Event::listen($eventClass, [\App\Listeners\RefreshDashboardCacheListener::class, 'handle']);
            Event::listen($eventClass, [\App\Listeners\UpdateFinancialHealthListener::class, 'handle']);
        }
        
        $generalEvents = [
            \App\Events\ProfileUpdated::class,
            \App\Events\PasswordUpdated::class,
            \App\Events\WalletCreated::class,
            \App\Events\WalletUpdated::class,
            \App\Events\WalletDeleted::class,
            \App\Events\CategoryCreated::class,
            \App\Events\CategoryUpdated::class,
            \App\Events\CategoryDeleted::class,
            \App\Events\BudgetCreated::class,
            \App\Events\BudgetUpdated::class,
            \App\Events\FinancialGoalCreated::class,
            \App\Events\FinancialGoalUpdated::class,
            \App\Events\FinancialGoalCompleted::class,
            \App\Events\BillCreated::class,
            \App\Events\BillUpdated::class,
            \App\Events\BillPaid::class,
            \App\Events\BudgetWarning::class,
            \App\Events\BudgetExceeded::class,
            \App\Events\FinancialGoalCreated::class,
            \App\Events\FinancialGoalUpdated::class,
            \App\Events\FinancialGoalCompleted::class,
        ];
        
        foreach ($generalEvents as $eventClass) {
            Event::listen($eventClass, [\App\Listeners\CreateActivityLogListener::class, 'handle']);
            Event::listen($eventClass, [\App\Listeners\CreateNotificationListener::class, 'handle']);
            Event::listen($eventClass, [\App\Listeners\RefreshDashboardCacheListener::class, 'handle']);
        }
    }
}


