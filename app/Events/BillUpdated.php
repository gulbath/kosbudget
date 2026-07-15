<?php

declare(strict_types=1);

namespace App\Events;

class BillUpdated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Bill & Subscription';
    }
}
