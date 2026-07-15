<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\BillRepository;
use App\Models\Bill;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;
use Exception;
use App\Events\BillCreated;
use App\Events\BillUpdated;

class BillService
{
    public function __construct(
        protected BillRepository $billRepository
    ) {}

    public function getPaginated(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->billRepository->getPaginated($userId, $perPage);
    }

    public function getUpcoming(int $userId, int $days = 30): Collection
    {
        return $this->billRepository->getUpcoming($userId, $days);
    }

    public function getBill(int $id, int $userId): Bill
    {
        $bill = $this->billRepository->findByIdAndUser($id, $userId);
        if (!$bill) {
            throw new Exception("Tagihan tidak ditemukan.");
        }
        return $bill;
    }

    public function create(int $userId, array $data): Bill
    {
        $data['user_id'] = $userId;
        $data['next_due_date'] = $data['due_date']; // Awal = due_date
        $data['status'] = 'active';
        
        $bill = $this->billRepository->create($data);
        
        BillCreated::dispatch($userId, $bill, null, $bill->toArray());
        
        return $bill;
    }

    public function update(int $id, int $userId, array $data): Bill
    {
        $bill = $this->getBill($id, $userId);
        $oldData = $bill->toArray();
        
        $this->billRepository->update($bill, $data);
        
        BillUpdated::dispatch($userId, $bill, $oldData, $bill->refresh()->toArray());
        
        return $bill;
    }

    public function delete(int $id, int $userId): bool
    {
        $bill = $this->getBill($id, $userId);
        return $this->billRepository->delete($bill);
    }

    public function calculateNextDueDate(Bill $bill): Carbon
    {
        $currentDate = Carbon::parse($bill->next_due_date);
        
        return match ($bill->billing_cycle) {
            'weekly' => $currentDate->addWeek(),
            'monthly' => $currentDate->addMonth(),
            'quarterly' => $currentDate->addMonths(3),
            'yearly' => $currentDate->addYear(),
            default => $currentDate->addMonth(),
        };
    }
    
    public function generateForecast(int $userId): array
    {
        $upcoming30 = $this->getUpcoming($userId, 30);
        $upcoming60 = $this->getUpcoming($userId, 60);
        $upcoming90 = $this->getUpcoming($userId, 90);
        
        return [
            '30_days' => [
                'total_amount' => $upcoming30->sum('amount'),
                'count' => $upcoming30->count(),
            ],
            '60_days' => [
                'total_amount' => $upcoming60->sum('amount'),
                'count' => $upcoming60->count(),
            ],
            '90_days' => [
                'total_amount' => $upcoming90->sum('amount'),
                'count' => $upcoming90->count(),
            ],
        ];
    }
    
    public function calculateHealth(Bill $bill): string
    {
        // Dummy logic based on last_paid_at and next_due_date
        if (!$bill->last_paid_at) {
            $now = Carbon::now();
            $due = Carbon::parse($bill->next_due_date);
            if ($now->isAfter($due)) return 'Critical';
            if ($now->diffInDays($due) <= 3) return 'Warning';
            return 'Good';
        }
        
        return 'Excellent'; // For simplicity
    }
}
