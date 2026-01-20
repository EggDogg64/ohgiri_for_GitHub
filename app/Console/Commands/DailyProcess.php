<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Odai;
use App\Services\ResultService;
use Throwable;

class DailyProcess extends Command
{
    protected $signature = 'daily:process';
    protected $description = 'Daily batch process';

    public function handle(): int
    {
      
        try {
            Odai::where('answer_start', '<=', now())
                ->where('state', 'Unused')
                ->update(['state' => 'Accepting']);

            Odai::where('answer_deadline', '<=', now())
                ->where('state', 'Accepting')
                ->update(['state' => 'Voting']);

            $closedOdais = Odai::where('voting_deadline', '<=', now())
                ->where('state', 'Voting')
                ->get();

            $resultService = app(ResultService::class);

            foreach ($closedOdais as $odai) {
                $resultService->makeResults($odai->id);
                $odai->update(['state' => 'Closed']);
            }

            return Command::SUCCESS;

        } catch (Throwable $e) {
            report($e);
            throw $e; // ← これが無いとメール飛ばない
        }
    }
}
