<?php

namespace App\Listeners;

use App\Events\BaseEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Services\FinancialPlanService;
use Carbon\Carbon;

class UpdateBudgetAllocationListener implements ShouldQueue
{
    public function __construct(protected FinancialPlanService $planService) {}

    public function handle(BaseEvent $event): void
    {
        if ($event->getModuleName() !== 'Expense') {
            return;
        }

        // When expense created/updated/deleted, recalculate usages for the active plan in that month/year
        // Get month & year from expense transaction_date
        $expense = $event->model;
        $date = Carbon::parse($expense->transaction_date);
        $month = $date->month;
        $year = $date->year;

        $plan = $this->planService->getActivePlanByMonthYear($event->userId, $month, $year);
        
        if ($plan) {
            $this->planService->recalculateUsages($plan);
        }
        
        // Also check if updated event caused date change (moved month/year), we should recalculate the old plan too
        $eventName = class_basename($event);
        if (str_ends_with($eventName, 'Updated') && $event->oldData) {
            $oldDate = Carbon::parse($event->oldData['transaction_date']);
            if ($oldDate->month !== $month || $oldDate->year !== $year) {
                $oldPlan = $this->planService->getActivePlanByMonthYear($event->userId, $oldDate->month, $oldDate->year);
                if ($oldPlan) {
                    $this->planService->recalculateUsages($oldPlan);
                }
            }
        }
    }
}
