<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\BillPayment;
use Illuminate\Database\Eloquent\Collection;

class BillPaymentRepository
{
    public function getByBillId(int $billId): Collection
    {
        return BillPayment::with(['wallet', 'expense'])
            ->where('bill_id', $billId)
            ->orderBy('paid_at', 'desc')
            ->get();
    }

    public function create(array $data): BillPayment
    {
        return BillPayment::create($data);
    }
}
