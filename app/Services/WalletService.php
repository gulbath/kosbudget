<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\WalletRepository;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Collection;
use Exception;

class WalletService
{
    public function __construct(
        protected WalletRepository $walletRepository
    ) {}

    public function getAll(int $userId): Collection
    {
        return $this->walletRepository->getAllByUserId($userId);
    }
    
    public function getWallet(int $id, int $userId): Wallet
    {
        $wallet = $this->walletRepository->findByIdAndUserId($id, $userId);
        if (!$wallet) {
            throw new Exception("Wallet tidak ditemukan atau Anda tidak memiliki akses.");
        }
        return $wallet;
    }

    public function createWallet(int $userId, array $data): Wallet
    {
        $data['user_id'] = $userId;
        $data['current_balance'] = $data['initial_balance'];
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : false;

        return $this->walletRepository->create($data);
    }

    public function updateWallet(int $id, int $userId, array $data): Wallet
    {
        $wallet = $this->getWallet($id, $userId);
        
        $diff = $data['initial_balance'] - $wallet->initial_balance;
        $data['current_balance'] = $wallet->current_balance + $diff;
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : false;

        $this->walletRepository->update($wallet, $data);
        return $wallet->refresh();
    }

    public function deleteWallet(int $id, int $userId): bool
    {
        $wallet = $this->getWallet($id, $userId);
        
        $walletCount = $this->walletRepository->getAllByUserId($userId)->count();
        if ($walletCount <= 1) {
            throw new Exception("Anda tidak dapat menghapus Wallet ini karena minimal harus tersisa 1 Wallet.");
        }

        return $this->walletRepository->delete($wallet);
    }
    
    public function getTotalBalance(int $userId): float
    {
        return $this->walletRepository->getTotalBalance($userId);
    }

    public function adjustBalance(int $id, int $userId, float $amount): void
    {
        $wallet = $this->getWallet($id, $userId);
        $this->walletRepository->update($wallet, ['current_balance' => $wallet->current_balance + $amount]);
    }
}



