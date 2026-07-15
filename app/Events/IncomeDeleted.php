<?php
namespace App\Events;

class IncomeDeleted extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Income';
    }
}
