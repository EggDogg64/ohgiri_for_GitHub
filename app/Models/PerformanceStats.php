<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class PerformanceStats extends Model
{
    /** @use HasFactory<\Database\Factories\PerformanceStatsFactory> */
    use HasFactory;

    public function user(): BelongsTo{
        
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

   public static function updateStats(int $rank, int $user_id): void
    {
        $column = match ($rank) {
            1 => 'first_place',
            2 => 'second_place',
            3 => 'third_place',
            default => 'top8_count',
        };

        DB::transaction(function () use ($user_id, $column) {
            $stats = self::firstOrCreate(
                ['user_id' => $user_id],
                [
                    'first_place' => 0,
                    'second_place' => 0,
                    'third_place' => 0,
                    'top8_count' => 0,
                ]
            );

            $stats->increment($column);
        });
    }
}
