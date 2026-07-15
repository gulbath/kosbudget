<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\GoalContributionRepository;
use App\Models\GoalContribution;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Events\GoalContributionCreated;
use App\Events\GoalContributionUpdated;
use App\Events\GoalContributionDeleted;
use App\Models\FinancialGoal;

class GoalContributionService
{
    public function __construct(
        protected GoalContributionRepository $contributionRepository,
        protected FinancialGoalService $goalService,
        protected WalletService $walletService
    ) {}
    
    public function getGoalContributions(int $goalId): \Illuminate\Database\Eloquent\Collection
    {
        return $this->contributionRepository->getByGoalId($goalId);
    }

    public function create(int $userId, array $data): GoalContribution
    {
        $goal = $this->goalService->getGoal((int)$data['financial_goal_id'], $userId);
        
        if ($goal->status === 'completed' || $goal->status === 'cancelled') {
            throw new Exception("Tidak dapat menambah kontribusi pada Goal yang sudah {$goal->status}.");
        }

        $wallet = $this->walletService->getWallet((int)$data['wallet_id'], $userId);
        if ($wallet->current_balance < $data['amount']) {
            throw new Exception("Transaksi ditolak. Saldo dompet '{$wallet->name}' tidak mencukupi untuk kontribusi ini.");
        }

        DB::beginTransaction();
        try {
            $contribution = $this->contributionRepository->create($data);
            
            // Perbarui current amount
            $this->goalService->updateCurrentAmount($goal);
            
            // Dispatch EDA Event -> Ini nantinya akan di-listen oleh UpdateWalletBalanceListener untuk memotong saldo dompet.
            GoalContributionCreated::dispatch($userId, $contribution, null, $contribution->toArray());
            
            DB::commit();
            return $contribution;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(int $id, int $userId, array $data): GoalContribution
    {
        $contribution = $this->contributionRepository->findById($id);
        if (!$contribution || $contribution->financialGoal->user_id !== $userId) {
            throw new Exception("Kontribusi tidak ditemukan.");
        }
        
        $goal = $contribution->financialGoal;
        if ($goal->status === 'completed' || $goal->status === 'cancelled') {
            throw new Exception("Tidak dapat mengubah kontribusi pada Goal yang sudah {$goal->status}.");
        }
        
        // Pengecekan saldo (selisih)
        $newWalletId = (int)$data['wallet_id'];
        $wallet = $this->walletService->getWallet($newWalletId, $userId);
        $amountDifference = (float)$data['amount'];
        
        if ($contribution->wallet_id === $newWalletId) {
            $amountDifference = (float)$data['amount'] - (float)$contribution->amount;
        }
        
        if ($amountDifference > 0 && $wallet->current_balance < $amountDifference) {
            throw new Exception("Transaksi ditolak. Saldo dompet '{$wallet->name}' tidak mencukupi untuk perubahan kontribusi ini.");
        }

        DB::beginTransaction();
        try {
            $oldData = $contribution->toArray();
            $this->contributionRepository->update($contribution, $data);
            $contribution->refresh();
            
            $this->goalService->updateCurrentAmount($goal);
            
            // UpdateWalletBalanceListener harus bisa memproses ini dengan cara Refund uang lama, potong uang baru
            GoalContributionUpdated::dispatch($userId, $contribution, $oldData, $contribution->toArray());
            
            DB::commit();
            return $contribution;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(int $id, int $userId): bool
    {
        $contribution = $this->contributionRepository->findById($id);
        if (!$contribution || $contribution->financialGoal->user_id !== $userId) {
            throw new Exception("Kontribusi tidak ditemukan.");
        }

        $goal = $contribution->financialGoal;
        
        DB::beginTransaction();
        try {
            $oldData = $contribution->toArray();
            
            $result = $this->contributionRepository->delete($contribution);
            
            $this->goalService->updateCurrentAmount($goal);
            
            GoalContributionDeleted::dispatch($userId, $contribution, $oldData, null);
            
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
