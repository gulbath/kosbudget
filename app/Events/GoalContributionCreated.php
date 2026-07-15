<?php

namespace App\Events;

class GoalContributionCreated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'FinancialGoal';
    }
}
