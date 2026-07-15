<?php
namespace App\Events;

class ExpenseDeleted extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Expense';
    }
}
