<?php

namespace App\Events;

class GoalContributionUpdated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'FinancialGoal';
    }
}
