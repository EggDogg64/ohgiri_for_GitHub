<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Answer;
use App\Models\Odai;

class VotePage extends Component
{
    /**
     * Create a new component instance.
     */
    public $odaiId;

    public function __construct($odaiId)
    {
        //
        $this -> odaiId = $odaiId;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    { 
        $answers = Answer::where('odai_id',$this->odaiId)->select('id','content')->orderBy('id', 'asc')->get()->shuffle();
        $a_odai = Odai::where('id',$this->odaiId)->first();
        $answersCount = $answers->count();
        
        $minTotalPoint = round($answersCount / 10);
     /*   if($answersCount <= 10){
            $minTotalPoint+=1;
        }
            */
        $data = ['answers' => $answers,'a_odai'=> $a_odai, 'minTotalPoint' => $minTotalPoint];
        return view('components.vote-page',$data);
    }



}
