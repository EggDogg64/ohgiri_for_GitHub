<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorevoteRequest;
use App\Http\Requests\UpdatevoteRequest;
use App\Models\Vote;
use App\Models\Odai;
use Illuminate\Http\Request;
use DateTime;
class VoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public $odaiId;
    public function index(Request $request)
    {
        //
        $odaiId = $request->odaiId;

        $voting_deadline = Odai::find($odaiId)->voting_deadline;

        if($voting_deadline->isPast()){
              return redirect('/');
            }

        return view('vote',['odaiId' => $odaiId]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorevoteRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(vote $vote)
    {
        //
    }

   
    public function vote(Request $request)
{
    // バリデーション
    $validated = $request->validate([
        'odaiId' => 'required|integer',
        'scores'  => 'required|array',
        'scores.*' => 'nullable|integer|min:1|max:3',
    ]);

    $user_Id  = auth()->id();  
    $birth_Y  = auth()->user()->birth_y;
    $ageZone  = $this->calcAgeZone($birth_Y);
    $gender   = auth()->user()->gender;

    $odaiId   = $validated['odaiId'];
    $scores   = $validated['scores'] ; // hidden の scores[...] が全部ここに入る

    $voting_deadline = Odai::find($odaiId)->voting_deadline;

    if($voting_deadline->isPast()){
         return redirect('/')->with('error', '投票時刻を過ぎているお題です。');
    }




    foreach ($scores as $answerId => $score) {

        // 空欄("") の場合は飛ばす
        if ($score === null || $score === "") {
           $score = 0;
        }

        Vote::updateOrCreate(
            // ★ 検索条件（unique の対象）
            [
                'answer_id'    => $answerId,
                'vote_user_id' => $user_Id,
            ],
            // ★ 更新 or 新規作成する値
            [
                'odai_id'        => $odaiId,
                'point'          => $score,
                'voter_age_zone' => $ageZone,
                'gender'         => $gender,
            ]
        );
    }

    return redirect('/')->with('success', '投票を送信しました！');
}
    public function calcAgeZone(string|DateTime $birthday): string
{
    // 生年月日を DateTime に統一
    $birth = $birthday instanceof DateTime ? $birthday : new DateTime($birthday);
    $now = new DateTime();

    $age = $now->diff($birth)->y;  // 年齢（誕生日未到来も正しく反映）

    if ($age >= 80) {
        return 'i';
    }

    $map = ['a','b','c','d','e','f','g','h']; // 0〜70代

    $index = intdiv($age, 10); // floor(age / 10)

    return $map[$index];

}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(vote $vote)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatevoteRequest $request, vote $vote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(vote $vote)
    {
        //
    }
}
