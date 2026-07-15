<?php
declare(strict_types=1);

namespace App\Policies;

use App\Models\FinancialPlan;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class FinancialPlanPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, FinancialPlan $plan): bool
    {
        return $user->id === $plan->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, FinancialPlan $plan): bool
    {
        return $user->id === $plan->user_id;
    }

    public function delete(User $user, FinancialPlan $plan): bool
    {
        return $user->id === $plan->user_id;
    }
}
