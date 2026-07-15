<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\FinancialGoalRepository;
use App\Models\FinancialGoal;
use Illuminate\Pagination\LengthAwarePaginator;
use Exception;
use Carbon\Carbon;
use App\Events\FinancialGoalCreated;
use App\Events\FinancialGoalUpdated;
use App\Events\FinancialGoalCompleted;
use Illuminate\Support\Facades\DB;

class FinancialGoalService
{
    public function __construct(
        protected FinancialGoalRepository $goalRepository
    ) {}

    public function getPaginated(int $userId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->goalRepository->getPaginated($userId, $filters, $perPage);
    }

    public function getGoal(int $id, int $userId): FinancialGoal
    {
        $goal = $this->goalRepository->findByIdAndUser($id, $userId);
        if (!$goal) {
            throw new Exception("Financial Goal tidak ditemukan.");
        }
        return $goal;
    }

    public function create(int $userId, array $data): FinancialGoal
    {
        $data['user_id'] = $userId;
        $data['current_amount'] = 0;
        $data['status'] = 'active';

        $goal = $this->goalRepository->create($data);
        
        FinancialGoalCreated::dispatch($userId, $goal, null, $goal->toArray());
        
        return $goal;
    }

    public function update(int $id, int $userId, array $data): FinancialGoal
    {
        $goal = $this->getGoal($id, $userId);
        $oldData = $goal->toArray();
        
        $this->goalRepository->update($goal, $data);
        
        FinancialGoalUpdated::dispatch($userId, $goal, $oldData, $goal->refresh()->toArray());
        
        // Cek jika target diturunkan dan sudah mencapai target
        $this->checkAutoCompletion($goal);
        
        return $goal;
    }

    public function delete(int $id, int $userId): bool
    {
        $goal = $this->getGoal($id, $userId);
        return $this->goalRepository->delete($goal);
    }
    
    public function updateCurrentAmount(FinancialGoal $goal): void
    {
        $goal->load('contributions');
        $total = $goal->contributions->sum('amount');
        
        $this->goalRepository->update($goal, ['current_amount' => $total]);
        
        $this->checkAutoCompletion($goal);
    }
    
    protected function checkAutoCompletion(FinancialGoal $goal): void
    {
        if ($goal->status !== 'completed' && $goal->current_amount >= $goal->target_amount) {
            $oldData = $goal->toArray();
            $this->goalRepository->update($goal, ['status' => 'completed']);
            $goal->refresh();
            
            FinancialGoalCompleted::dispatch($goal->user_id, $goal, $oldData, $goal->toArray());
        }
    }
    
    /**
     * @return array [health => string, projection_months => int|null]
     */
    public function calculateHealthAndProjection(FinancialGoal $goal): array
    {
        if ($goal->status === 'completed') {
            return ['health' => 'Excellent', 'projection_months' => 0];
        }

        $now = Carbon::now();
        $createdAt = Carbon::parse($goal->created_at);
        $deadline = Carbon::parse($goal->deadline);
        
        $monthsElapsed = max(1, $createdAt->diffInMonths($now));
        $avgMonthlyContribution = $goal->current_amount / $monthsElapsed;
        
        $remainingAmount = $goal->target_amount - $goal->current_amount;
        $projectionMonths = null;
        
        if ($avgMonthlyContribution > 0) {
            $projectionMonths = (int) ceil($remainingAmount / $avgMonthlyContribution);
        }
        
        $monthsToDeadline = max(0, $now->diffInMonths($deadline));
        
        $health = 'Good';
        if ($projectionMonths === null) {
            // Belum ada kontribusi sama sekali
            $health = $monthsToDeadline < 3 ? 'Critical' : 'Warning';
        } else {
            if ($projectionMonths <= $monthsToDeadline) {
                $health = 'Excellent';
            } elseif ($projectionMonths <= $monthsToDeadline + 2) {
                $health = 'Warning';
            } else {
                $health = 'Critical';
            }
        }
        
        return [
            'health' => $health,
            'projection_months' => $projectionMonths
        ];
    }
}
