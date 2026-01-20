<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\Result;
use App\Models\Vote;
use App\Models\PerformanceStats;
use Illuminate\Support\Facades\DB;

class ResultService
{
    public function makeResults(int $odaiId): void
    {
        DB::transaction(function () use ($odaiId) {

            $voteResults = Vote::where('odai_id', $odaiId)
                ->select('answer_id')
                ->selectRaw('SUM(point) as total_point')
                ->groupBy('answer_id')
                ->get()
                ->keyBy('answer_id');

            $answers = Answer::where('odai_id', $odaiId)->get();

            foreach ($answers as $answer) {
                $point = $voteResults[$answer->id]->total_point ?? 0;

                $hasVoted = Vote::where('odai_id', $odaiId)
                    ->where('vote_user_id', $answer->user_id)
                    ->exists();

                if ($hasVoted) {
                    $point += 3;
                }

                Result::create([
                    'odai_id'   => $odaiId,
                    'answer_id' => $answer->id,
                    'user_id'   => $answer->user_id,
                    'point'     => $point,
                    'has_voted' => $hasVoted,
                ]);
            }

            $this->makeRankData($odaiId);
        });
    }

    private function makeRankData(int $odaiId): void
    {
        $results = Result::where('odai_id', $odaiId)
            ->orderByDesc('point')
            ->get();

        $rank = 1;
        $prevPoint = null;

        foreach ($results as $index => $result) {
            if ($prevPoint !== null && $result->point < $prevPoint) {
                $rank = $index + 1;
            }

            $result->update(['rank' => $rank]);

            if ($rank <= 8) {
                PerformanceStats::updateStats($rank, $result->user_id);
            }

            $prevPoint = $result->point;
        }
    }
}
