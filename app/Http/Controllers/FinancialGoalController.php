<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreFinancialGoalRequest;
use App\Http\Requests\UpdateFinancialGoalRequest;
use App\Services\FinancialGoalService;
use App\Services\GoalContributionService;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Exception;

class FinancialGoalController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected FinancialGoalService $goalService,
        protected GoalContributionService $contributionService,
        protected WalletService $walletService
    ) {}

    public function index(Request $request): View
    {
        $userId = Auth::id();
        $filters = $request->only(['status']);
        
        $goals = $this->goalService->getPaginated($userId, $filters);

        // Pre-calculate health & projection for index view
        foreach ($goals as $goal) {
            $stats = $this->goalService->calculateHealthAndProjection($goal);
            $goal->health_status = $stats['health'];
            $goal->projection_months = $stats['projection_months'];
            $goal->progress_percentage = $goal->target_amount > 0 ? min(100, ($goal->current_amount / $goal->target_amount) * 100) : 0;
        }

        return view('financial_goals.index', compact('goals'));
    }

    public function create(): View
    {
        return view('financial_goals.create');
    }

    public function store(StoreFinancialGoalRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $this->goalService->create(Auth::id(), $data);
            
            return redirect()->route('financial_goals.index')->with('success', 'Target Tabungan berhasil dibuat!');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id): View
    {
        $userId = Auth::id();
        $goal = $this->goalService->getGoal($id, $userId);
        
        $this->authorize('view', $goal);
        
        $stats = $this->goalService->calculateHealthAndProjection($goal);
        $goal->health_status = $stats['health'];
        $goal->projection_months = $stats['projection_months'];
        $goal->progress_percentage = $goal->target_amount > 0 ? min(100, ($goal->current_amount / $goal->target_amount) * 100) : 0;
        
        $contributions = $this->contributionService->getGoalContributions($id);
        $wallets = $this->walletService->getAll($userId);
        
        return view('financial_goals.show', compact('goal', 'contributions', 'wallets'));
    }

    public function edit(int $id): View
    {
        $userId = Auth::id();
        $goal = $this->goalService->getGoal($id, $userId);
        
        $this->authorize('update', $goal);
        
        return view('financial_goals.edit', compact('goal'));
    }

    public function update(UpdateFinancialGoalRequest $request, int $id): RedirectResponse
    {
        try {
            $userId = Auth::id();
            $goal = $this->goalService->getGoal($id, $userId);
            
            $this->authorize('update', $goal);
            
            $data = $request->validated();
            $this->goalService->update($id, $userId, $data);
            
            return redirect()->route('financial_goals.show', $id)->with('success', 'Target Tabungan berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $userId = Auth::id();
            $goal = $this->goalService->getGoal($id, $userId);
            
            $this->authorize('delete', $goal);
            
            $this->goalService->delete($id, $userId);
            
            return redirect()->route('financial_goals.index')->with('success', 'Target Tabungan berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
