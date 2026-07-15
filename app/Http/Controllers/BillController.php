<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreBillRequest;
use App\Http\Requests\UpdateBillRequest;
use App\Services\BillService;
use App\Models\Category;
use App\Models\Wallet;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function __construct(
        protected BillService $billService
    ) {}

    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $bills = $this->billService->getPaginated($userId);
        $forecast = $this->billService->generateForecast($userId);
        
        return view('bills.index', compact('bills', 'forecast'));
    }

    public function create()
    {
        $categories = Category::where('user_id', auth()->id())->where('type', 'expense')->get();
        $wallets = Wallet::where('user_id', auth()->id())->get();
        return view('bills.create', compact('categories', 'wallets'));
    }

    public function store(StoreBillRequest $request)
    {
        $this->billService->create($request->user()->id, $request->validated());
        return redirect()->route('bills.index')->with('success', 'Tagihan/Langganan berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $userId = auth()->id();
        $bill = $this->billService->getBill($id, $userId);
        
        $health = $this->billService->calculateHealth($bill);
        $wallets = Wallet::where('user_id', $userId)->get();
        
        // Load relationships
        $bill->load(['payments.wallet', 'payments.expense']);
        
        return view('bills.show', compact('bill', 'health', 'wallets'));
    }

    public function edit(int $id)
    {
        $bill = $this->billService->getBill($id, auth()->id());
        $categories = Category::where('user_id', auth()->id())->where('type', 'expense')->get();
        $wallets = Wallet::where('user_id', auth()->id())->get();
        
        return view('bills.edit', compact('bill', 'categories', 'wallets'));
    }

    public function update(UpdateBillRequest $request, int $id)
    {
        $this->billService->update($id, $request->user()->id, $request->validated());
        return redirect()->route('bills.show', $id)->with('success', 'Tagihan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->billService->delete($id, auth()->id());
        return redirect()->route('bills.index')->with('success', 'Tagihan berhasil dihapus.');
    }
}
