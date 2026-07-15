<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Services\ExpenseService;
use App\Services\WalletService;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Exception;

class ExpenseController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected ExpenseService $expenseService,
        protected WalletService $walletService,
        protected CategoryService $categoryService
    ) {}

    public function index(Request $request): View
    {
        $userId = Auth::id();
        $filters = $request->only(['search', 'wallet_id', 'category_id']);
        
        $expenses = $this->expenseService->getPaginated($userId, $filters);
        $wallets = $this->walletService->getAll($userId);
        $categories = $this->categoryService->getAll($userId);

        return view('expenses.index', compact('expenses', 'wallets', 'categories'));
    }

    public function create(): View
    {
        $userId = Auth::id();
        $wallets = $this->walletService->getAll($userId);
        $categories = $this->categoryService->getAll($userId);
        
        return view('expenses.create', compact('wallets', 'categories'));
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $attachment = $request->file('attachment');
            
            $this->expenseService->create(Auth::id(), $data, $attachment);
            
            return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil dicatat!');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id): View
    {
        $userId = Auth::id();
        $expense = $this->expenseService->getExpense($id, $userId);
        
        $this->authorize('view', $expense);
        
        return view('expenses.show', compact('expense'));
    }

    public function edit(int $id): View
    {
        $userId = Auth::id();
        $expense = $this->expenseService->getExpense($id, $userId);
        
        $this->authorize('update', $expense);
        
        $wallets = $this->walletService->getAll($userId);
        $categories = $this->categoryService->getAll($userId);
        
        return view('expenses.edit', compact('expense', 'wallets', 'categories'));
    }

    public function update(UpdateExpenseRequest $request, int $id): RedirectResponse
    {
        try {
            $userId = Auth::id();
            $expense = $this->expenseService->getExpense($id, $userId);
            
            $this->authorize('update', $expense);
            
            $data = $request->validated();
            $attachment = $request->file('attachment');
            
            $this->expenseService->update($id, $userId, $data, $attachment);
            
            return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $userId = Auth::id();
            $expense = $this->expenseService->getExpense($id, $userId);
            
            $this->authorize('delete', $expense);
            
            $this->expenseService->delete($id, $userId);
            
            return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
