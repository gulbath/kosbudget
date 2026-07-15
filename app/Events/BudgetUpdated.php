<?php
namespace App\Events;

class BudgetUpdated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Budget';
    }
}
