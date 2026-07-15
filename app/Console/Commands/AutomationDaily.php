<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AutomationService;
use Exception;

class AutomationDaily extends Command
{
    protected $signature = 'automation:daily';
    protected $description = 'Menjalankan semua proses otomasi daily';

    public function handle(AutomationService $service): int
    {
        $this->info("Memulai Automation Engine: daily tasks...");
        
        try {
            $service->runDailyTasks();
            $this->info("Berhasil menjalankan daily tasks.");
            return Command::SUCCESS;
        } catch (Exception $e) {
            $this->error("Gagal menjalankan daily tasks: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
