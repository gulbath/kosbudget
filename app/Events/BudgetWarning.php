<?php

namespace App\Events;

class BudgetWarning extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'FinancialPlan';
    }
}
