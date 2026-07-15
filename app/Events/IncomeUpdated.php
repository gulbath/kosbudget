<?php
namespace App\Events;

class IncomeUpdated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Income';
    }
}
