<?php

namespace App\Events;

class BudgetExceeded extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'FinancialPlan';
    }
}
