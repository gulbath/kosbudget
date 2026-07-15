<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Bill;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class BillRepository
{
    public function getPaginated(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return Bill::with(['category', 'wallet'])
            ->where('user_id', $userId)
            ->orderBy('next_due_date', 'asc')
            ->paginate($perPage);
    }

    public function getUpcoming(int $userId, int $days = 30): Collection
    {
        return Bill::with(['category'])
            ->where('user_id', $userId)
            ->whereIn('status', ['active', 'paused'])
            ->where('next_due_date', '<=', now()->addDays($days))
            ->orderBy('next_due_date', 'asc')
            ->get();
    }

    public function findByIdAndUser(int $id, int $userId): ?Bill
    {
        return Bill::where('id', $id)->where('user_id', $userId)->first();
    }
    
    public function findById(int $id): ?Bill
    {
        return Bill::find($id);
    }

    public function create(array $data): Bill
    {
        return Bill::create($data);
    }

    public function update(Bill $bill, array $data): bool
    {
        return $bill->update($data);
    }

    public function delete(Bill $bill): bool
    {
        return $bill->delete();
    }
}
