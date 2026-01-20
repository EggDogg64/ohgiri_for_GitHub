<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CheckCronHeartbeat extends Command
{
    protected $signature = 'cron:check-heartbeat';
    protected $description = 'Detect cron not running';

    public function handle(): int
    {
        try {
            $lastRun = Cache::get('cron_heartbeat');

            if (!$lastRun) {
                throw new \RuntimeException('Cron heartbeat not found');
            }

            if (now()->diffInMinutes($lastRun) > 5) {
                throw new \RuntimeException(
                    'Cron stopped. Last run: ' . $lastRun
                );
            }

            return Command::SUCCESS;

        } catch (Throwable $e) {
            report($e);
            throw $e; // ← Scheduler failure 扱い
        }
    }
}
