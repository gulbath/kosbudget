<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreWalletRequest;
use App\Http\Requests\UpdateWalletRequest;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Exception;

class WalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    public function index(): View
    {
        $wallets = $this->walletService->getAll(Auth::id());
        $totalBalance = $this->walletService->getTotalBalance(Auth::id());
        return view('wallets.index', compact('wallets', 'totalBalance'));
    }

    public function create(): View
    {
        return view('wallets.create');
    }

    public function store(StoreWalletRequest $request): RedirectResponse
    {
        try {
            $this->walletService->createWallet(Auth::id(), $request->validated());
            return redirect()->route('wallets.index')->with('success', 'Wallet berhasil ditambahkan.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function show(int $id): View
    {
        try {
            $wallet = $this->walletService->getWallet($id, Auth::id());
            return view('wallets.show', compact('wallet'));
        } catch (Exception $e) {
            abort(404);
        }
    }

    public function edit(int $id): View
    {
        try {
            $wallet = $this->walletService->getWallet($id, Auth::id());
            return view('wallets.edit', compact('wallet'));
        } catch (Exception $e) {
            abort(404);
        }
    }

    public function update(UpdateWalletRequest $request, int $id): RedirectResponse
    {
        try {
            $this->walletService->updateWallet($id, Auth::id(), $request->validated());
            return redirect()->route('wallets.index')->with('success', 'Wallet berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->walletService->deleteWallet($id, Auth::id());
            return redirect()->route('wallets.index')->with('success', 'Wallet berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->route('wallets.index')->withErrors($e->getMessage());
        }
    }
}
