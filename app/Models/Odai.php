<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
class Odai extends Model
{
    /** @use HasFactory<\Database\Factories\OdaiFactory> */
    use HasFactory;

    protected $guarded = []; 

    protected $casts = [
    'answer_start' =>  'datetime',
    'answer_deadline' =>  'datetime',
    'voting_deadline' => 'datetime',
   ];

    public function answer(): HasMany
    {
        // このFoodTypeモデルに関連する複数のFoodモデルを取得する関係を定義します。
        // 'food_type_name'は、Foodモデル側の外部キーです。
        // 'name'は、FoodTypeモデル側の主キーです。
        return $this->hasMany(Answer::class, 'odai_id', 'id');
    }



    public static function getTodaysOdai(){
        $odais = Odai::where('state', 'Accepting')
               ->withExists([
                    'myAnswer as has_answered',
                 ])
                ->with('myAnswer')
                ->orderBy('id')
                ->get();
            
        return $odais;
    }

    public static function getVotingOdai(){
        $odais =  Odai::where('state', 'Voting')
                        ->withExists([
                        'vote as has_voted' => fn ($q) =>
                        $q->where('vote_user_id', auth()->id()),
                      ])
                       ->orderBy('id')
                       ->get();
            
        return $odais;
    }

    public static function getClosed(){

         return Odai::where('state', 'Closed')
                    ->orderBy('voting_deadline', 'desc')
                    ->take(3)
                    ->with([
                       'result' => function ($q) {
                               $q->where('rank', '<=', 3)
                                 ->orderBy('rank')
                                 ->with(['user', 'answer']);
                                }
                            ]) ->get();
    }

    public function vote(): HasMany
    {
        // このFoodTypeモデルに関連する複数のFoodモデルを取得する関係を定義します。
        // 'food_type_name'は、Foodモデル側の外部キーです。
        // 'name'は、FoodTypeモデル側の主キーです。
        return $this->hasMany(Vote::class, 'odai_id', 'id');
    }

        public function result(): HasMany
    {
        // このFoodTypeモデルに関連する複数のFoodモデルを取得する関係を定義します。
        // 'food_type_name'は、Foodモデル側の外部キーです。
        // 'name'は、FoodTypeモデル側の主キーです。
        return $this->hasMany(Result::class, 'odai_id', 'id');
    }

    public function myAnswer()
    {
        return $this->hasOne(Answer::class)
                    ->where('user_id', auth()->id());
    }
}
