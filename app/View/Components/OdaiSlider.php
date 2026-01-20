<?php

namespace App\View\Components;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Odai;
use App\Models\Answer;
class OdaiSlider extends Component
{
    /**
     * Create a new component instance.
     */
    public $data; 
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $odai_List = Odai::getTodaysOdai();
        
        $data = [
            'odai_List' => $odai_List,
        ];
        return view('components.odai-slider',$data);

    }
}
