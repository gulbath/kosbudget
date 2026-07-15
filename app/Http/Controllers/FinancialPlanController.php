<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreFinancialPlanRequest;
use App\Http\Requests\UpdateFinancialPlanRequest;
use App\Services\FinancialPlanService;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Exception;

class FinancialPlanController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected FinancialPlanService $planService,
        protected CategoryService $categoryService
    ) {}

    public function index(Request $request): View
    {
        $userId = Auth::id();
        $plans = $this->planService->getPaginated($userId);

        return view('financial_plans.index', compact('plans'));
    }

    public function create(): View
    {
        $userId = Auth::id();
        $categories = $this->categoryService->getAll($userId);
        
        // Dapatkan rekomendasi berdasarkan histori 3 bulan terakhir
        $recommendations = $this->planService->getBudgetRecommendation($userId);
        
        return view('financial_plans.create', compact('categories', 'recommendations'));
    }

    public function store(StoreFinancialPlanRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $this->planService->create(Auth::id(), $data);
            
            return redirect()->route('financial_plans.index')->with('success', 'Rencana Keuangan berhasil dibuat!');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id): View
    {
        $userId = Auth::id();
        $plan = $this->planService->getPlan($id, $userId);
        
        $this->authorize('view', $plan);
        $plan->load('budgetAllocations.category');
        
        return view('financial_plans.show', compact('plan'));
    }

    public function edit(int $id): View
    {
        $userId = Auth::id();
        $plan = $this->planService->getPlan($id, $userId);
        
        $this->authorize('update', $plan);
        $plan->load('budgetAllocations');
        
        $categories = $this->categoryService->getAll($userId);
        $recommendations = $this->planService->getBudgetRecommendation($userId);
        
        return view('financial_plans.edit', compact('plan', 'categories', 'recommendations'));
    }

    public function update(UpdateFinancialPlanRequest $request, int $id): RedirectResponse
    {
        try {
            $userId = Auth::id();
            $plan = $this->planService->getPlan($id, $userId);
            
            $this->authorize('update', $plan);
            
            $data = $request->validated();
            $this->planService->update($id, $userId, $data);
            
            return redirect()->route('financial_plans.show', $id)->with('success', 'Rencana Keuangan berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $userId = Auth::id();
            $plan = $this->planService->getPlan($id, $userId);
            
            $this->authorize('delete', $plan);
            
            $this->planService->delete($id, $userId);
            
            return redirect()->route('financial_plans.index')->with('success', 'Rencana Keuangan berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
