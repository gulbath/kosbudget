<?php

namespace App\Listeners;

use App\Events\BaseEvent;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateNotificationListener implements ShouldQueue
{
    public function __construct(protected NotificationService $notificationService) {}

    public function handle(BaseEvent $event): void
    {
        $module = strtolower($event->getModuleName());
        $eventName = class_basename($event);
        
        // Example: Only notify on creation of Income/Expense or specific things
        if (in_array($module, ['income', 'expense']) && str_ends_with($eventName, 'Created')) {
            $amountFormatted = \App\Helpers\FormatHelper::rupiah((float) ($event->newData['amount'] ?? 0));
            $title = ucfirst($module) . ' Baru';
            $message = "Anda berhasil mencatat $module sebesar $amountFormatted.";
            
            $this->notificationService->create(
                $event->userId,
                $module,
                $title,
                $message,
                $module === 'income' ? 'fa-arrow-down' : 'fa-arrow-up',
                $module === 'income' ? '#198754' : '#dc3545',
                null
            );
        }
    }
}
