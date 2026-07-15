<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AutomationService;
use Exception;

class AutomationYearly extends Command
{
    protected $signature = 'automation:yearly';
    protected $description = 'Menjalankan semua proses otomasi yearly';

    public function handle(AutomationService $service): int
    {
        $this->info("Memulai Automation Engine: yearly tasks...");
        
        try {
            $service->runYearlyTasks();
            $this->info("Berhasil menjalankan yearly tasks.");
            return Command::SUCCESS;
        } catch (Exception $e) {
            $this->error("Gagal menjalankan yearly tasks: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
