<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Odai;

class VoteSlider extends Component
{
    public $odai_List;

    public function __construct()
    {
        // コンポーネント生成時に DB を取得（正しい位置）
        $this->odai_List = Odai::getVotingOdai();
    }

    public function render()
    {
        // Blade に public プロパティが自動で渡される
        return view('components.vote-slider');
    }
}
