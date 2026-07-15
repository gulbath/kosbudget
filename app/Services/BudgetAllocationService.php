<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\BudgetAllocationRepository;
use App\Models\BudgetAllocation;
use App\Events\BudgetWarning;
use App\Events\BudgetExceeded;

class BudgetAllocationService
{
    public function __construct(
        protected BudgetAllocationRepository $allocationRepository
    ) {}

    public function updateUsage(BudgetAllocation $allocation, float $usedAmount): void
    {
        $allocated = (float) $allocation->allocated_amount;
        $remaining = $allocated - $usedAmount;
        $warningLimit = ($allocation->warning_percentage / 100) * $allocated;
        
        $status = 'normal';
        if ($usedAmount > $allocated) {
            $status = 'exceeded';
        } elseif ($usedAmount >= $warningLimit) {
            $status = 'warning';
        }

        $data = [
            'used_amount' => $usedAmount,
            'remaining_amount' => $remaining,
            'status' => $status,
        ];
        
        $oldStatus = $allocation->status;
        
        $this->allocationRepository->update($allocation, $data);
        
        // Dispatch Event for EDA Notification
        if ($status === 'exceeded' && $oldStatus !== 'exceeded') {
            BudgetExceeded::dispatch($allocation->financialPlan->user_id, $allocation, null, $allocation->toArray());
        } elseif ($status === 'warning' && $oldStatus !== 'warning') {
            BudgetWarning::dispatch($allocation->financialPlan->user_id, $allocation, null, $allocation->toArray());
        }
    }
}
