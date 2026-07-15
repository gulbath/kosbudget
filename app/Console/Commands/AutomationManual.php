<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AutomationService;
use Exception;

class AutomationManual extends Command
{
    protected $signature = 'automation:manual {tasks?*}';
    protected $description = 'Menjalankan proses otomasi secara manual (daily, weekly, monthly, yearly)';

    public function handle(AutomationService $service): int
    {
        $tasks = $this->argument('tasks');
        
        if (empty($tasks)) {
            $this->warn("Tentukan task yang ingin dijalankan. Contoh: php artisan automation:manual daily weekly");
            return Command::INVALID;
        }

        $this->info("Memulai Automation Engine manual: " . implode(', ', $tasks));
        
        try {
            $service->runManualTasks($tasks);
            $this->info("Berhasil mengeksekusi manual tasks.");
            return Command::SUCCESS;
        } catch (Exception $e) {
            $this->error("Gagal mengeksekusi manual tasks: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
