<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Odai;
use App\Models\Answer;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\like>
 */
class LikeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $odai_id = Odai::query()->where('state', 'Closed')->inRandomOrder()->value('id');
        $answer = Answer::query()->where('odai_id',$odai_id)->inRandomOrder()->first();
        return [
            //
            'odai_id' => $odai_id,
            'answer_id' => $answer->id,
            'user_id' =>User::query()->inRandomOrder()->value('id'),
        ];
    }
}
