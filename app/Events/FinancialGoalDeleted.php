<?php
namespace App\Events;

class FinancialGoalDeleted extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'FinancialGoal';
    }
}
