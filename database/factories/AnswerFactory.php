<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Odai;
use App\Models\Answer;

class AnswerFactory extends Factory
{
    protected $model = Answer::class;

    public function definition(): array
    {
        $state_Arr = ['Voting', 'Closed'];
        $state = $state_Arr[array_rand($state_Arr)];
        return [
            'user_id' => User::query()->inRandomOrder()->value('id'),
            'odai_id' => Odai::query()->where('state',$state)->inRandomOrder()->value('id'),
            'content' => fake('ja_JP')->realTextBetween(2, 18),
        ];
    }
}
