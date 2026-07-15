<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\FinancialPlanRepository;
use App\Repositories\BudgetAllocationRepository;
use App\Models\FinancialPlan;
use Illuminate\Pagination\LengthAwarePaginator;
use Exception;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Expense;

class FinancialPlanService
{
    public function __construct(
        protected FinancialPlanRepository $planRepository,
        protected BudgetAllocationRepository $allocationRepository
    ) {}

    public function getPaginated(int $userId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->planRepository->getPaginated($userId, $filters, $perPage);
    }

    public function getPlan(int $id, int $userId): FinancialPlan
    {
        $plan = $this->planRepository->findByIdAndUser($id, $userId);
        if (!$plan) {
            throw new Exception("Data Financial Plan tidak ditemukan.");
        }
        return $plan;
    }

    public function getActivePlanByMonthYear(int $userId, int $month, int $year): ?FinancialPlan
    {
        return $this->planRepository->findActiveByMonthYear($userId, $month, $year);
    }

    public function create(int $userId, array $data): FinancialPlan
    {
        $data['user_id'] = $userId;
        $data['status'] = 'active'; // Langsung aktif saat dibuat
        
        // Zero based budgeting check: Total allocated must not exceed total income.
        $totalAllocated = 0;
        if (!empty($data['allocations'])) {
            foreach ($data['allocations'] as $alloc) {
                $totalAllocated += (float)$alloc['allocated_amount'];
            }
        }
        
        $totalIncome = (float)$data['total_income'];
        if ($totalAllocated > $totalIncome) {
            throw new Exception("Total alokasi melebihi pemasukan (Zero-Based Budget).");
        }

        $data['total_budget'] = $totalAllocated;
        $data['remaining_budget'] = $totalIncome - $totalAllocated;
        $data['budget_health'] = 100; // Awal selalu 100

        DB::beginTransaction();
        try {
            $plan = $this->planRepository->create($data);
            
            if (!empty($data['allocations'])) {
                foreach ($data['allocations'] as $alloc) {
                    $allocData = [
                        'financial_plan_id' => $plan->id,
                        'category_id' => $alloc['category_id'],
                        'allocated_amount' => $alloc['allocated_amount'],
                        'warning_percentage' => $alloc['warning_percentage'] ?? 80,
                        'used_amount' => 0,
                        'remaining_amount' => $alloc['allocated_amount'],
                        'status' => 'normal',
                    ];
                    $this->allocationRepository->create($allocData);
                }
            }

            DB::commit();
            return $plan;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(int $id, int $userId, array $data): FinancialPlan
    {
        $plan = $this->getPlan($id, $userId);

        $totalAllocated = 0;
        if (!empty($data['allocations'])) {
            foreach ($data['allocations'] as $alloc) {
                $totalAllocated += (float)$alloc['allocated_amount'];
            }
        }
        
        $totalIncome = (float)$data['total_income'];
        if ($totalAllocated > $totalIncome) {
            throw new Exception("Total alokasi melebihi pemasukan (Zero-Based Budget).");
        }

        $data['total_budget'] = $totalAllocated;
        $data['remaining_budget'] = $totalIncome - $totalAllocated;
        
        DB::beginTransaction();
        try {
            $this->planRepository->update($plan, $data);
            
            // Delete old allocations and create new
            $this->allocationRepository->deleteByPlanId($plan->id);
            
            if (!empty($data['allocations'])) {
                foreach ($data['allocations'] as $alloc) {
                    $allocData = [
                        'financial_plan_id' => $plan->id,
                        'category_id' => $alloc['category_id'],
                        'allocated_amount' => $alloc['allocated_amount'],
                        'warning_percentage' => $alloc['warning_percentage'] ?? 80,
                        // Ideally we should retain old used_amount if category exists, 
                        // for simplicity we reset it, or we shouldn't allow changing category after active.
                        // Actually better to keep used_amount. But wait, if they change allocations in middle of month,
                        // We must fetch existing used amounts.
                        'used_amount' => 0, 
                        'remaining_amount' => $alloc['allocated_amount'],
                        'status' => 'normal',
                    ];
                    $this->allocationRepository->create($allocData);
                }
            }

            // Sync usages after update
            $this->recalculateUsages($plan);

            DB::commit();
            return $plan;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(int $id, int $userId): bool
    {
        $plan = $this->getPlan($id, $userId);
        return $this->planRepository->delete($plan);
    }
    
    public function recalculateUsages(FinancialPlan $plan): void
    {
        // Hitung ulang used_amount dari Expense di bulan dan tahun yang sama.
        $plan->load('budgetAllocations');
        $month = $plan->month;
        $year = $plan->year;
        
        // Expense::whereMonth('transaction_date', $month)->whereYear('transaction_date', $year)->where('user_id', $plan->user_id)
        $expenses = Expense::whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month)
            ->where('user_id', $plan->user_id)
            ->get();
            
        $allocService = app(BudgetAllocationService::class);
            
        foreach ($plan->budgetAllocations as $alloc) {
            $totalUsed = $expenses->where('category_id', $alloc->category_id)->sum('amount');
            $allocService->updateUsage($alloc, (float)$totalUsed);
        }
        
        $this->updateBudgetHealth($plan);
    }

    public function updateBudgetHealth(FinancialPlan $plan): void
    {
        $plan->load('budgetAllocations');
        $totalBudget = (float)$plan->total_budget;
        
        if ($totalBudget == 0) {
            $this->planRepository->update($plan, ['budget_health' => 100]);
            return;
        }
        
        $totalUsed = $plan->budgetAllocations->sum('used_amount');
        $health = 100 - (($totalUsed / $totalBudget) * 100);
        
        if ($health < 0) $health = 0;
        
        $this->planRepository->update($plan, ['budget_health' => (int)$health]);
    }
    
    /**
     * Hitung rata-rata pengeluaran per kategori selama 3 bulan terakhir
     */
    public function getBudgetRecommendation(int $userId): array
    {
        $threeMonthsAgo = Carbon::now()->subMonths(3)->startOfMonth();
        
        $averages = Expense::with('category')
            ->where('user_id', $userId)
            ->where('transaction_date', '>=', $threeMonthsAgo)
            ->select('category_id', DB::raw('SUM(amount)/3 as avg_amount'))
            ->groupBy('category_id')
            ->get();
            
        $recommendations = [];
        foreach ($averages as $avg) {
            $recommendations[$avg->category_id] = round((float)$avg->avg_amount);
        }
        
        return $recommendations;
    }
}
