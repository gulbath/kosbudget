<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Automation Engine Scheduler
Schedule::command('automation:daily')->dailyAt('00:00')->withoutOverlapping();
Schedule::command('automation:weekly')->weeklyOn(1, '01:00')->withoutOverlapping();
Schedule::command('automation:monthly')->monthlyOn(1, '02:00')->withoutOverlapping();
Schedule::command('automation:yearly')->yearlyOn(1, 1, '03:00')->withoutOverlapping();
