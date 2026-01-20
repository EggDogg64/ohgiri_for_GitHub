<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;
use App\Models\Odai;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\odai>
 */
class OdaiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Odai::class;
    public function definition(): array
    {
        $isText = fake()->boolean(80); // 80% で true
        if($isText){
            $content = fake('ja_JP')->unique()->realTextBetween(5, 20);
        }else{
            $content = null;
        }
        
        $state_Arr = ['Unused', 'Accepting', 'Voting', 'Closed'];
        $state = $state_Arr[array_rand($state_Arr)];

       
        
        if($state !== 'Unused'){
        $timeSchedules = $this->makeTimeSchedules($state);
        return [
            //
            'type' => $isText? 'text' : 'image',
            'content' => $content,
            'media_path' => $isText? null:'/test_images/sample.jpg',
            'state' => $state,
            'answer_start' => $timeSchedules['answer_start'],
            'answer_deadline' => $timeSchedules['answer_deadline'],
            'voting_deadline' => $timeSchedules['voting_deadline'],
            

        ]; 
        }else{
             return [
            //
            'type' => $isText? 'text' : 'image',
            'content' => $content,
            'media_path' => $isText? null:'/test_images/sample.jpg',
            'state' => $state,
        ]; 
        }

    }

public function makeTimeSchedules(string $state): array
{
    $now = Carbon::now();

    if ($state === 'Closed') {
        $end   = Carbon::today()->subWeek();
        $start = Carbon::today()->subYear();

        $randomTimestamp = rand($start->timestamp, $end->timestamp);

        $baseDateTime = Carbon::createFromTimestamp($randomTimestamp)
            ->setTime(13, 0, 0);

        return [
            'answer_start'    => $baseDateTime->toDateTimeString(),
            'answer_deadline' => $baseDateTime->copy()->addHours(24)->toDateTimeString(),
            'voting_deadline' => $baseDateTime->copy()->addHours(48)->toDateTimeString(),
        ];
    }
    $baseTime = Carbon::now()->setTime(13, 0, 0);


    if ($state === 'Accepting') {
        $answerStart =  $baseTime->copy()->subHour(); // 現在時刻の1時間前

        return [
            'answer_start'    => $answerStart->toDateTimeString(),
            'answer_deadline' => $baseTime->copy()->addHours(24)->toDateTimeString(),
            'voting_deadline' => $baseTime->copy()->addHours(48)->toDateTimeString(),
        ];
    }else{
        return [
            'answer_start'    => now()->copy()->subHours(25)->toDateTimeString(),
            'answer_deadline' => now()->copy()->subHour()->toDateTimeString(),
            'voting_deadline' => $baseTime->copy()->addHours(24)->toDateTimeString(),
        ];
    }
   

   // throw new \InvalidArgumentException("Invalid state: {$state}");
}
}
