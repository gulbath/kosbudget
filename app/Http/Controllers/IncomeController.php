<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreIncomeRequest;
use App\Http\Requests\UpdateIncomeRequest;
use App\Services\IncomeService;
use App\Services\WalletService;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Exception;

class IncomeController extends Controller
{
    public function __construct(
        protected IncomeService $incomeService,
        protected WalletService $walletService,
        protected CategoryService $categoryService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'wallet_id', 'category_id', 'payment_method', 'date_from', 'date_to']);
        $incomes = $this->incomeService->getPaginated(Auth::id(), $filters);
        
        $wallets = $this->walletService->getAll(Auth::id());
        $categories = $this->categoryService->getAll(Auth::id())->where('type', 'income');

        return view('incomes.index', compact('incomes', 'wallets', 'categories'));
    }

    public function create(): View
    {
        $wallets = $this->walletService->getAll(Auth::id());
        $categories = $this->categoryService->getAll(Auth::id())->where('type', 'income');
        
        return view('incomes.create', compact('wallets', 'categories'));
    }

    public function store(StoreIncomeRequest $request): RedirectResponse
    {
        try {
            $attachment = $request->file('attachment');
            $this->incomeService->create(Auth::id(), $request->validated(), $attachment);
            
            return redirect()->route('incomes.index')->with('success', 'Pemasukan berhasil dicatat.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function show(int $id): View
    {
        try {
            $income = $this->incomeService->getIncome($id, Auth::id());
            return view('incomes.show', compact('income'));
        } catch (Exception $e) {
            abort(404);
        }
    }

    public function edit(int $id): View
    {
        try {
            $income = $this->incomeService->getIncome($id, Auth::id());
            $wallets = $this->walletService->getAll(Auth::id());
            $categories = $this->categoryService->getAll(Auth::id())->where('type', 'income');
            
            return view('incomes.edit', compact('income', 'wallets', 'categories'));
        } catch (Exception $e) {
            return redirect()->route('incomes.index')->withErrors($e->getMessage());
        }
    }

    public function update(UpdateIncomeRequest $request, int $id): RedirectResponse
    {
        try {
            $attachment = $request->file('attachment');
            $this->incomeService->update($id, Auth::id(), $request->validated(), $attachment);
            
            return redirect()->route('incomes.index')->with('success', 'Pemasukan berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->incomeService->delete($id, Auth::id());
            return redirect()->route('incomes.index')->with('success', 'Pemasukan berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->route('incomes.index')->withErrors($e->getMessage());
        }
    }
}
