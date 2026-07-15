<?php

namespace App\Listeners;

use App\Events\BaseEvent;
use App\Helpers\LogHelper;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateActivityLogListener implements ShouldQueue
{
    public function handle(BaseEvent $event): void
    {
        $eventName = class_basename($event);
        $module = $event->getModuleName();
        $action = 'update';
        
        if (str_ends_with($eventName, 'Created')) {
            $action = 'create';
        } elseif (str_ends_with($eventName, 'Deleted')) {
            $action = 'delete';
        }

        $description = "User melakukan $action pada modul $module.";
        
        LogHelper::logActivity(
            $module, 
            $action, 
            $description, 
            $event->oldData, 
            $event->newData
        );
    }
}
