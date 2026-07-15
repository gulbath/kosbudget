<?php

namespace App\Events;

class GoalContributionDeleted extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'FinancialGoal';
    }
}
