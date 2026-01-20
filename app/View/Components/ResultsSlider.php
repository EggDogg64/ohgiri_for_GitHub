<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Odai;

class ResultsSlider extends Component
{
    /**
     * Create a new component instance.
     */
    public $odai_List;
    public function __construct()
    {
        //
        $this->odai_List = Odai::getClosed();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    { 
        $data = ['odai_List' => $this->odai_List];
        
        return view('components.results-slider',$data);
    }
}
