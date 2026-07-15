<?php
namespace App\Events;

class BudgetCreated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Budget';
    }
}
