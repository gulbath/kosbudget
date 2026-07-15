<?php
namespace App\Events;

class IncomeCreated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Income';
    }
}
