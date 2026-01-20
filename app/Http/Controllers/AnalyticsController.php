<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnalyticsRequest;
use Illuminate\Http\Request;
use App\Models\Vote;
use App\Models\Answer;
class AnalyticsController extends Controller
{
    //
    public function index(AnalyticsRequest $request)
    {
        $answerId = $request->answerId;

        $answer = Answer::find($answerId);



        $odaiId = Answer::query()->where('id',$answerId)->value('odai_id');

        $analyticsAll = $this->makeAnalyticsByPoint($answerId);

        $threePointArr = $analyticsAll['three'];
        $twoPointArr   = $analyticsAll['two'];
        $onePointArr   = $analyticsAll['one'];

        $analyticsMen = $this->makeAnalyticsByPoint($answerId, 'm');

        $menThreePointArr = $analyticsMen['three'];
        $menTwoPointArr   = $analyticsMen['two'];
        $menOnePointArr   = $analyticsMen['one'];


        $analyticsWomen = $this->makeAnalyticsByPoint($answerId, 'f');

        $womenThreePointArr = $analyticsWomen['three'];
        $womenTwoPointArr   = $analyticsWomen['two'];
        $womenOnePointArr   = $analyticsWomen['one'];

        $genderCountsTotal = Vote::where('odai_id', $odaiId)
                        ->select('gender')
                        ->selectRaw('COUNT(DISTINCT vote_user_id) as total')
                        ->groupBy('gender')
                        ->pluck('total', 'gender');
        
        $mensCountTotal = $genderCountsTotal['m'] ??  0;

        $womensCountTotal = $genderCountsTotal['f'] ?? 0;


        $genderCountsYourAnswer = Vote::where('answer_id', $answerId)
                        ->select('gender')
                        ->selectRaw('COUNT(DISTINCT vote_user_id) as total')
                        ->groupBy('gender')
                        ->pluck('total', 'gender');
        
        $mensCount = $genderCountsYourAnswer['m'] ??  0;

        $womensCount = $genderCountsYourAnswer['f'] ?? 0;



        $data =[
                'mensCountTotal' => $mensCountTotal,
                'womensCountTotal' => $womensCountTotal,
                'mensCount' => $mensCount,
                'womensCount' => $womensCount,
                'answer' => $answer,
                'odaiId' => $odaiId,
                'threePointArr'=>$threePointArr,
                'twoPointArr'=>$twoPointArr,
                'onePointArr'=>$onePointArr,

                'menThreePointArr'=>$menThreePointArr,
                 'menTwoPointArr' => $menTwoPointArr, 
                 'menOnePointArr'=>$menOnePointArr,

                 'womenThreePointArr' => $womenThreePointArr,
                 'womenTwoPointArr' => $womenTwoPointArr,
                  'womenOnePointArr' => $womenOnePointArr,
            ];
      

        return view('analizePage', $data);
    }

public function makeAnalyticsByPoint( int $answerId,?string $gender = null): array {
    $zones = ['a','b','c','d','e','f','g','h','i'];
    $zoneIndex = array_flip($zones);

    // 初期化
    $result = [
        3 => array_fill(0, 9, 0),
        2 => array_fill(0, 9, 0),
        1 => array_fill(0, 9, 0),
    ];

    // ===== 1クエリ =====
    $query = Vote::query()
        ->where('answer_id', $answerId)
        ->whereIn('point', [1, 2, 3])
        ->select('voter_age_zone', 'point')
        ->selectRaw('SUM(point) as total_point')
        ->groupBy('voter_age_zone', 'point');

    // gender が指定されている場合だけ追加
    if ($gender !== null) {
        $query->where('gender', $gender);
    }

    $rows = $query->get();

    // ===== 整形 =====
    foreach ($rows as $row) {
        $zone = $row->voter_age_zone;
        $point = (int) $row->point;

        if (!isset($zoneIndex[$zone])) {
            continue;
        }

        $index = $zoneIndex[$zone];
        $result[$point][$index] = (int) $row->total_point;
    }

    return [
        'three' => $result[3],
        'two'   => $result[2],
        'one'   => $result[1],
    ];
}
}
