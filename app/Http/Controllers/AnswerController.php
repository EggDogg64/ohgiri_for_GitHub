<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreanswerRequest;
use App\Http\Requests\UpdateanswerRequest;
use App\Models\Answer;
use App\Models\Odai;
use Illuminate\Http\Request;


class AnswerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreanswerRequest $request)
    {
        //
      $validated = $request->validated();

    Answer::updateOrCreate(
        [
            'odai_id' => $validated['odai_id'],
            'user_id' => auth()->id(),   // ← ここで強制的に現在のユーザーIDにする
        ],
        [
            'content' => $validated['content'],
        ]
    );

    return redirect('/');
    }

    /**
     * Display the specified resource.
     */
    public function show(answer $answer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(answer $answer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateanswerRequest $request, answer $answer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(answer $answer)
    {
        //
    }

    public function remove(Request $request)
    {
        //
        $odai = Odai::find($request->odai_id);

        if (!$odai) {
        return back()->withErrors(['odai_id' => '指定されたお題が存在しません。'])->withInput();
    }

    // due_date が null の場合は許可（締切なし）
    if (!is_null($odai->answer_deadline) && $odai->answer_deadline <= now()) {
        return back()->withErrors(['odai_id' => 'このお題の取り消し期限は終了しています。'])->withInput();
    }

        Answer::where('user_id',auth()->id())->where('odai_id',$request->odai_id)->delete();
        return redirect('/');
    }
}
