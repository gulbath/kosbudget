<?php

namespace App\Events;

class FinancialGoalUpdated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'FinancialGoal';
    }
}
