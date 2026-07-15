<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreBillPaymentRequest;
use App\Services\BillPaymentService;
use Illuminate\Http\Request;
use Exception;

class BillPaymentController extends Controller
{
    public function __construct(
        protected BillPaymentService $paymentService
    ) {}

    public function store(StoreBillPaymentRequest $request)
    {
        try {
            $this->paymentService->payBill($request->user()->id, $request->validated());
            return redirect()->back()->with('success', 'Pembayaran tagihan berhasil dicatat.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
