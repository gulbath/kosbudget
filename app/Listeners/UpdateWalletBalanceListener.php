<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\BaseEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Services\WalletService;

class UpdateWalletBalanceListener implements ShouldQueue
{
    public function __construct(protected WalletService $walletService) {}

    public function handle(BaseEvent $event): void
    {
        $eventName = class_basename($event);
        $module = $event->getModuleName();
        
        if ($module === 'Income') {
            if ($eventName === 'IncomeCreated') {
                $this->addBalance($event->model->wallet_id, (float)$event->model->amount, $event->userId);
            } elseif ($eventName === 'IncomeDeleted') {
                $this->subtractBalance($event->oldData['wallet_id'], (float)$event->oldData['amount'], $event->userId);
            } elseif ($eventName === 'IncomeUpdated') {
                $oldWalletId = $event->oldData['wallet_id'];
                $newWalletId = $event->model->wallet_id;
                $oldAmount = (float)$event->oldData['amount'];
                $newAmount = (float)$event->model->amount;
                
                if ($oldWalletId === $newWalletId) {
                    $difference = $newAmount - $oldAmount;
                    $this->addBalance($newWalletId, $difference, $event->userId);
                } else {
                    $this->subtractBalance($oldWalletId, $oldAmount, $event->userId);
                    $this->addBalance($newWalletId, $newAmount, $event->userId);
                }
            }
        }
        
        if ($module === 'Expense' || $module === 'FinancialGoal') {
            
            if ($module === 'FinancialGoal' && !str_contains($eventName, 'GoalContribution')) {
                return;
            }

            if ($eventName === 'ExpenseCreated' || $eventName === 'GoalContributionCreated') {
                $this->subtractBalance($event->model->wallet_id, (float)$event->model->amount, $event->userId);
            } elseif ($eventName === 'ExpenseDeleted' || $eventName === 'GoalContributionDeleted') {
                $this->addBalance($event->oldData['wallet_id'], (float)$event->oldData['amount'], $event->userId);
            } elseif ($eventName === 'ExpenseUpdated' || $eventName === 'GoalContributionUpdated') {
                $oldWalletId = $event->oldData['wallet_id'];
                $newWalletId = $event->model->wallet_id;
                $oldAmount = (float)$event->oldData['amount'];
                $newAmount = (float)$event->model->amount;
                
                if ($oldWalletId === $newWalletId) {
                    $difference = $newAmount - $oldAmount;
                    $this->subtractBalance($newWalletId, $difference, $event->userId);
                } else {
                    $this->addBalance($oldWalletId, $oldAmount, $event->userId);
                    $this->subtractBalance($newWalletId, $newAmount, $event->userId);
                }
            }
        }
    }

    protected function addBalance(int $walletId, float $amount, int $userId): void
    {
        if ($amount == 0) return;
        $this->walletService->adjustBalance($walletId, $userId, $amount);
    }

    protected function subtractBalance(int $walletId, float $amount, int $userId): void
    {
        $this->addBalance($walletId, -$amount, $userId);
    }
}
