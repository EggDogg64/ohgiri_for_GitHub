<?php

namespace App\View\Components;

use App\Models\PerformanceStats;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\User;

class PerformanceStatsComp extends Component
{
    /**
     * Create a new component instance.
     */
    public $userId;
    public function __construct(int $userId)
    {
        //
        $this->userId = $userId;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $stats = PerformanceStats::where('user_id',$this->userId)->first();
        $twitterID = User::where('id',$this->userId)->value('twitter_userID');

        $data =['stats' => $stats, 'twitterID' => $twitterID];
        return view('components.performance-stats-comp',$data);
    }
}
