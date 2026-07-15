<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\GoalContribution;
use Illuminate\Database\Eloquent\Collection;

class GoalContributionRepository
{
    public function getByGoalId(int $goalId): Collection
    {
        return GoalContribution::with('wallet')
            ->where('financial_goal_id', $goalId)
            ->orderBy('contribution_date', 'desc')
            ->get();
    }
    
    public function findById(int $id): ?GoalContribution
    {
        return GoalContribution::with('financialGoal')->find($id);
    }

    public function create(array $data): GoalContribution
    {
        return GoalContribution::create($data);
    }

    public function update(GoalContribution $contribution, array $data): bool
    {
        return $contribution->update($data);
    }

    public function delete(GoalContribution $contribution): bool
    {
        return $contribution->delete();
    }
}
