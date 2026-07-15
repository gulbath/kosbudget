<?php

namespace App\Events;

class FinancialGoalCreated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'FinancialGoal';
    }
}
