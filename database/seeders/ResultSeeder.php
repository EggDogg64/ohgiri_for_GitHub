<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Services\ResultService;
use App\Models\Odai;
class ResultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $closedOdais =  Odai::where('state', 'Closed')->get();

       $resultService = app(ResultService::class);

       foreach($closedOdais as $a_closed_odai){
              $resultService->makeResults($a_closed_odai->id);
       }
    }
}
