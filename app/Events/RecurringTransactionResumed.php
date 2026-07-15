<?php

declare(strict_types=1);

namespace App\Events;

class RecurringTransactionResumed extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Recurring Transaction';
    }
}
