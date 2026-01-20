<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Answer;

class PastAnswers extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
         $answers = Answer::with('odai') ///N+1問題回避
    ->join('odais', 'answers.odai_id', '=', 'odais.id')
    ->where('answers.user_id', auth()->id())
    ->where('odais.state', 'Closed')
    ->whereNotNull('odais.voting_deadline')
    ->orderBy('odais.answer_start', 'desc')
    ->select('answers.*')
    ->paginate(5);

        
        return view('components.past-answers',['answers'=> $answers]);
    }
}
