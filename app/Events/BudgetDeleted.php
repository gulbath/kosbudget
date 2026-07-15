<?php
namespace App\Events;

class BudgetDeleted extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Budget';
    }
}
