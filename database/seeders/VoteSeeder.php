<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vote;
use App\Models\Answer;
use Illuminate\Database\QueryException;

class VoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      
  $answers = Answer::whereHas('odai', fn ($q) =>
            $q->whereIn('state', ['Voting', 'Closed'])
        )->get();

        foreach ($answers as $answer) {
            Vote::factory()->create([
                'odai_id' => $answer->odai_id,
                'answer_id' => $answer->id,
            ]);
        }
    }
}
