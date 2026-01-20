<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Odai;
use Throwable;

class OdaiProcess extends Command
{
    protected $signature = 'odai:process';
    protected $description = 'Odai setup process';

    public function handle(): int
    {
        try {
            $odais = Odai::where('state', 'Unused')
                ->orderBy('id')
                ->limit(3)
                ->get();

            $base = now();

            foreach ($odais as $odai) {
                $odai->update([
                    'answer_start'    => $base->copy()->setTime(13, 0),
                    'answer_deadline' => $base->copy()->addDay()->setTime(13, 0),
                    'voting_deadline' => $base->copy()->addDays(2)->setTime(13, 0),
                ]);
            }

            return Command::SUCCESS;

        } catch (Throwable $e) {
            report($e);
            throw $e;
        }
    }
}
