<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreRecurringTransactionRequest;
use App\Http\Requests\UpdateRecurringTransactionRequest;
use App\Services\RecurringTransactionService;
use App\Models\Category;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Exception;

class RecurringTransactionController extends Controller
{
    public function __construct(
        protected RecurringTransactionService $service
    ) {}

    public function index(Request $request)
    {
        $transactions = $this->service->getPaginated($request->user()->id, $request->all());
        return view('recurring_transactions.index', compact('transactions'));
    }

    public function create()
    {
        $categories = Category::where('user_id', auth()->id())->get();
        $wallets = Wallet::where('user_id', auth()->id())->get();
        return view('recurring_transactions.create', compact('categories', 'wallets'));
    }

    public function store(StoreRecurringTransactionRequest $request)
    {
        $this->service->create($request->user()->id, $request->validated());
        return redirect()->route('recurring_transactions.index')->with('success', 'Transaksi berulang berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $transaction = $this->service->getTransaction($id, auth()->id());
        
        // Preview next 5 schedules
        $previews = [];
        $currentNext = $transaction->next_run_at ? Carbon::parse($transaction->next_run_at) : Carbon::parse($transaction->start_date)->startOfDay();
        for ($i = 0; $i < 5; $i++) {
            if ($transaction->end_date && $currentNext->format('Y-m-d') > $transaction->end_date) {
                break;
            }
            if ($transaction->max_occurrences && ($transaction->executed_count + $i) >= $transaction->max_occurrences) {
                break;
            }
            $previews[] = $currentNext->copy();
            $currentNext = $this->service->calculateNextRun($transaction->frequency, $transaction->interval_value, $currentNext);
        }

        return view('recurring_transactions.show', compact('transaction', 'previews'));
    }

    public function edit(int $id)
    {
        $transaction = $this->service->getTransaction($id, auth()->id());
        $categories = Category::where('user_id', auth()->id())->get();
        $wallets = Wallet::where('user_id', auth()->id())->get();
        
        return view('recurring_transactions.edit', compact('transaction', 'categories', 'wallets'));
    }

    public function update(UpdateRecurringTransactionRequest $request, int $id)
    {
        $this->service->update($id, $request->user()->id, $request->validated());
        return redirect()->route('recurring_transactions.show', $id)->with('success', 'Transaksi berulang berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->service->delete($id, auth()->id());
        return redirect()->route('recurring_transactions.index')->with('success', 'Transaksi berulang berhasil dihapus.');
    }

    public function executeNow(int $id)
    {
        try {
            $this->service->executeNow($id, auth()->id());
            return redirect()->back()->with('success', 'Transaksi berulang berhasil dieksekusi secara manual.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function pause(int $id)
    {
        $this->service->pause($id, auth()->id());
        return redirect()->back()->with('success', 'Transaksi berulang berhasil dihentikan sementara.');
    }

    public function resume(int $id)
    {
        $this->service->resume($id, auth()->id());
        return redirect()->back()->with('success', 'Transaksi berulang berhasil dilanjutkan.');
    }
}
