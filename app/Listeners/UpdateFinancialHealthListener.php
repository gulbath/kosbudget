<?php

namespace App\Listeners;

use App\Events\BaseEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Services\DashboardService;

class UpdateFinancialHealthListener implements ShouldQueue
{
    public function __construct(protected DashboardService $dashboardService) {}

    public function handle(BaseEvent $event): void
    {
        // Trigger calculation (which updates cache/DB in the future)
        $this->dashboardService->calculateHealthScore($event->userId);
    }
}
