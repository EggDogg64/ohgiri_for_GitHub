<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Vote extends Model
{
    /** @use HasFactory<\Database\Factories\VoteFactory> */
    use HasFactory;

    protected $guarded = []; 

    public function odai(): BelongsTo{
       
        return $this->belongsTo(Odai::class, 'odai_id', 'id');
    }

    public function answer(): BelongsTo{
        
        return $this->belongsTo(Answer::class, 'answer_id', 'id');
    }

    public function vote_user(): BelongsTo{
      
        return $this->belongsTo(User::class, 'vote_user_id', 'id');
    }
   

}
