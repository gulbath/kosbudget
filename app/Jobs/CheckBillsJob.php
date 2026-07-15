<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\Bill;
use Carbon\Carbon;
use App\Services\NotificationService;

class CheckBillsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(NotificationService $notificationService): void
    {
        Log::info('CheckBillsJob: Memulai pemeriksaan tagihan yang akan jatuh tempo.');

        $bills = Bill::where('status', 'active')->get();
        $today = Carbon::today();

        foreach ($bills as $bill) {
            $dueDate = Carbon::parse($bill->next_due_date);
            $diffDays = $today->diffInDays($dueDate, false);

            if ($diffDays == 7 || $diffDays == 3 || $diffDays == 1) {
                $this->sendReminder($notificationService, $bill, $diffDays, $dueDate);
            } elseif ($diffDays == 0) {
                $this->sendReminder($notificationService, $bill, 0, $dueDate);
            } elseif ($diffDays < 0) {
                // Overdue
                $notificationService->create(
                    $bill->user_id,
                    'alert',
                    "Tagihan Terlambat!",
                    "Tagihan {$bill->name} telah lewat jatuh tempo pada {$dueDate->format('d M Y')}. Harap segera lunasi.",
                    'fas fa-exclamation-circle',
                    'danger',
                    route('bills.show', $bill->id)
                );
            }
        }

        Log::info('CheckBillsJob: Selesai memeriksa tagihan.');
    }

    private function sendReminder(NotificationService $notificationService, Bill $bill, int $days, Carbon $dueDate): void
    {
        $timeText = $days == 0 ? "HARI INI!" : "H-{$days}";
        $color = $days == 0 ? 'danger' : 'warning';
        
        $notificationService->create(
            $bill->user_id,
            'reminder',
            "Pengingat Tagihan ({$timeText})",
            "Tagihan {$bill->name} sebesar Rp " . number_format($bill->amount, 0, ',', '.') . " jatuh tempo pada {$dueDate->format('d M Y')}.",
            'fas fa-bell',
            $color,
            route('bills.show', $bill->id)
        );
    }
}
