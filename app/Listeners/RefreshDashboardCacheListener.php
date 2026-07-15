<?php

namespace App\Listeners;

use App\Events\BaseEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Cache;

class RefreshDashboardCacheListener implements ShouldQueue
{
    public function handle(BaseEvent $event): void
    {
        Cache::tags(['dashboard_user_' . $event->userId])->flush();
    }
}
