<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Odai;
use App\Models\Answer;
class PastAnswersController extends Controller
{
    //
    public function index()
    {
        //
        $answers = Answer::with('odai') ///N+1問題回避
    ->join('odais', 'answers.odai_id', '=', 'odais.id')
    ->where('answers.user_id', auth()->id())
    ->where('odais.state', 'Closed')
    ->whereNotNull('odais.voting_deadline')
    ->orderBy('odais.answer_start', 'desc')
    ->select('answers.*')
    ->paginate(5);

        return view('pastAnswers',['answers'=> $answers]);
    }

}
