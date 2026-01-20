<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Like;
use Illuminate\Database\QueryException;
class LikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $targetCount = 1000; // 作りたい件数
        $created = 0;

        while ($created < $targetCount) {
            try {
                Like::factory()->create();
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
