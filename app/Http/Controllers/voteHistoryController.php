<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vote;
use App\Models\Odai;

use Illuminate\Support\Facades\DB;

class voteHistoryController extends Controller
{
    // 
        public function index()
    {
        //
        DB::flushQueryLog();
        DB::enableQueryLog();

    // ← A or B のクエリを書く
       
        $userId = auth()->id();
    $votes_List = Vote::with([
            'odai',
            'answer.user',
        ])
        ->where('vote_user_id', $userId)
        ->where('point', '>=', 1)
        ->whereHas('odai', function ($q) {
            $q->where('state', 'Closed');
        })
        ->whereHas('answer')
        ->orderByDesc(
            Odai::select('answer_start')
                ->whereColumn('odais.id', 'votes.odai_id')
        )
        ->paginate(5);
       $queries = DB::getQueryLog();

       logger()->info('SQL COUNT', [
              'count' => count($queries),
            ]);

        return view('voteHistory',compact('votes_List'));

    }

}
