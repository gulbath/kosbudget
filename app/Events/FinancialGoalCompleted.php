<?php

namespace App\Events;

class FinancialGoalCompleted extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'FinancialGoal';
    }
}
