<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AutomationService;
use Exception;

class AutomationMonthly extends Command
{
    protected $signature = 'automation:monthly';
    protected $description = 'Menjalankan semua proses otomasi monthly';

    public function handle(AutomationService $service): int
    {
        $this->info("Memulai Automation Engine: monthly tasks...");
        
        try {
            $service->runMonthlyTasks();
            $this->info("Berhasil menjalankan monthly tasks.");
            return Command::SUCCESS;
        } catch (Exception $e) {
            $this->error("Gagal menjalankan monthly tasks: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
