<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Result extends Model
{
    /** @use HasFactory<\Database\Factories\ResultFactory> */
    use HasFactory;

    protected $guarded = []; 

    public function answer(): BelongsTo{
        
        return $this->belongsTo(Answer::class, 'answer_id', 'id');
    }

    public function user(): BelongsTo{
        
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function odai(): BelongsTo{
       
        return $this->belongsTo(Odai::class, 'odai_id', 'id');
    }

    public function like(): HasMany{
        return $this->hasMany(Like::class);
    }





}
