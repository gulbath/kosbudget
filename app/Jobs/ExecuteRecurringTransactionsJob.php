<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Services\RecurringTransactionService;
use App\Repositories\RecurringTransactionRepository;
use Exception;

class ExecuteRecurringTransactionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(
        RecurringTransactionRepository $repository,
        RecurringTransactionService $service
    ): void {
        Log::info('ExecuteRecurringTransactionsJob: Memulai eksekusi transaksi berulang.');

        $dueTransactions = $repository->getDueTransactions();

        foreach ($dueTransactions as $transaction) {
            try {
                $service->execute($transaction);
            } catch (Exception $e) {
                Log::error("Gagal mengeksekusi recurring transaction ID: {$transaction->id} - " . $e->getMessage());
            }
        }

        Log::info('ExecuteRecurringTransactionsJob: Selesai mengeksekusi transaksi berulang.');
    }
}
