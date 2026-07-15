<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\BillPaymentRepository;
use App\Repositories\BillRepository;
use App\Models\BillPayment;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Events\BillPaid;

class BillPaymentService
{
    public function __construct(
        protected BillPaymentRepository $paymentRepository,
        protected BillRepository $billRepository,
        protected BillService $billService,
        protected ExpenseService $expenseService,
        protected WalletService $walletService
    ) {}

    public function getPaymentHistory(int $billId): \Illuminate\Database\Eloquent\Collection
    {
        return $this->paymentRepository->getByBillId($billId);
    }

    public function payBill(int $userId, array $data): BillPayment
    {
        $bill = $this->billService->getBill((int)$data['bill_id'], $userId);
        
        if ($bill->status !== 'active') {
            throw new Exception("Hanya tagihan berstatus aktif yang dapat dibayar.");
        }

        $wallet = $this->walletService->getWallet((int)$data['wallet_id'], $userId);
        if ($wallet->current_balance < $data['amount']) {
            throw new Exception("Saldo dompet '{$wallet->name}' tidak mencukupi untuk pembayaran ini.");
        }

        DB::beginTransaction();
        try {
            // 1. Jika auto_create_expense = true, catat sebagai pengeluaran
            $expenseId = null;
            if ($bill->auto_create_expense) {
                $expenseData = [
                    'wallet_id' => $wallet->id,
                    'category_id' => $bill->category_id,
                    'amount' => $data['amount'],
                    'transaction_date' => $data['paid_at'],
                    'payment_method' => 'other',
                    'note' => $data['note'] ?? "Pembayaran {$bill->name}",
                ];
                
                // create() pada ExpenseService akan melempar event ExpenseCreated
                // yang akan memotong saldo dompet otomatis via UpdateWalletBalanceListener
                $expense = $this->expenseService->create($userId, $expenseData);
                $expenseId = $expense->id;
            } else {
                // Jika tidak tercatat di pengeluaran, dompet tetap harus dipotong manual via event BillPaid
                // Atau bisa diputuskan auto_create_expense selalu aktif.
                // Untuk sekarang, kita panggil walletService manual jika tidak lewat expense.
                $this->walletService->adjustBalance($wallet->id, $userId, -1 * (float)$data['amount']);
            }

            // 2. Simpan Bill Payment
            $data['expense_id'] = $expenseId;
            $payment = $this->paymentRepository->create($data);

            // 3. Hitung Next Due Date & Perbarui Bill
            $nextDueDate = $this->billService->calculateNextDueDate($bill);
            $this->billRepository->update($bill, [
                'last_paid_at' => $data['paid_at'],
                'next_due_date' => $nextDueDate->format('Y-m-d')
            ]);
            
            // 4. Dispatch Event
            BillPaid::dispatch($userId, $bill, null, $payment->toArray());
            
            DB::commit();
            return $payment;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
