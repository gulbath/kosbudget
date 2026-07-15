<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Auth;

class LogHelper
{
    public static function logActivity(string $module, string $action, string $description, ?array $oldData = null, ?array $newData = null): void
    {
        if (Auth::check()) {
            $service = app(ActivityLogService::class);
            $service->createLog(Auth::id(), $module, $action, $description, $oldData, $newData);
        }
    }
}
