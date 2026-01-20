<?php

namespace Database\Seeders;

use App\Models\Answer;
use Illuminate\Database\Seeder;
use Illuminate\Database\QueryException;

class AnswerSeeder extends Seeder
{
    public function run(): void
    {
        $targetCount = 700; // 作りたい件数
        $created = 0;

        while ($created < $targetCount) {
            try {
                Answer::factory()->create();
                $created++;
            } catch (QueryException $e) {
                if ($e->errorInfo[1] === 1062) {
                    continue; // 重複 → 作り直し
                }
                throw $e; // その他エラーはそのまま
            }
        }
    }
}
