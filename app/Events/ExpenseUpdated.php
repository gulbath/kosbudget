<?php
namespace App\Events;

class ExpenseUpdated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Expense';
    }
}
