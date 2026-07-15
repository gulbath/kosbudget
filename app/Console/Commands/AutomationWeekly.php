<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AutomationService;
use Exception;

class AutomationWeekly extends Command
{
    protected $signature = 'automation:weekly';
    protected $description = 'Menjalankan semua proses otomasi weekly';

    public function handle(AutomationService $service): int
    {
        $this->info("Memulai Automation Engine: weekly tasks...");
        
        try {
            $service->runWeeklyTasks();
            $this->info("Berhasil menjalankan weekly tasks.");
            return Command::SUCCESS;
        } catch (Exception $e) {
            $this->error("Gagal menjalankan weekly tasks: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
