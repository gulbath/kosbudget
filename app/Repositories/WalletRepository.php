<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Wallet;
use Illuminate\Database\Eloquent\Collection;

class WalletRepository
{
    public function getAllByUserId(int $userId): Collection
    {
        return Wallet::where('user_id', $userId)->get();
    }

    public function findByIdAndUserId(int $id, int $userId): ?Wallet
    {
        return Wallet::where('id', $id)->where('user_id', $userId)->first();
    }

    public function create(array $data): Wallet
    {
        return Wallet::create($data);
    }

    public function update(Wallet $wallet, array $data): bool
    {
        return $wallet->update($data);
    }

    public function delete(Wallet $wallet): bool
    {
        return $wallet->delete();
    }
    
    public function getTotalBalance(int $userId): float
    {
        return (float) Wallet::where('user_id', $userId)->where('is_active', true)->sum('current_balance');
    }
}
