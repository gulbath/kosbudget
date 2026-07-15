<?php
namespace App\Events;

class ExpenseCreated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Expense';
    }
}
