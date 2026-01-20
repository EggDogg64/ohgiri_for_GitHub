<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Odai;
use App\Models\Answer;
use DateTime;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\vote>
 */
class VoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
               $user = User::query()->inRandomOrder()->firstOrFail();

        return [
            // odai_id / answer_id は Seeder から注入される
            'vote_user_id'     => $user->id,
            'gender'           => $user->gender,
            'voter_age_zone'   => $this->calcAgeZone($user->birth_y),
            'point'            => fake()->randomElement([1,1,1,1,1,1,2,2, 3]),
        ];
    }

    public function calcAgeZone(string|DateTime $birthday): string
{
    // 生年月日を DateTime に統一
    $birth = $birthday instanceof DateTime ? $birthday : new DateTime($birthday);
    $now = new DateTime();

    $age = $now->diff($birth)->y;  // 年齢（誕生日未到来も正しく反映）

    if ($age >= 80) {
        return 'i';
    }

    $map = ['a','b','c','d','e','f','g','h']; // 0〜70代

    $index = intdiv($age, 10); // floor(age / 10)

    return $map[$index];
}
}
