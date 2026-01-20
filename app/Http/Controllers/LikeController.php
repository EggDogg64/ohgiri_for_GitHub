<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorelikeRequest;
use App\Http\Requests\UpdatelikeRequest;
use App\Models\Like;
use App\Models\Odai;
use App\Models\Answer;

class LikeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function toggle(Answer $answer)
    {
        $userId = auth()->id();

        $like = Like::where('answer_id', $answer->id)
            ->where('user_id', $userId)
            ->first();

        if ($like) {
            $like->delete();
            return response()->json(['liked' => false]);
        }

        Like::create([
            'user_id' => $userId,
            'odai_id' => $answer->odai_id,
            'answer_id' => $answer->id,
        ]);

        return response()->json(['liked' => true]);
    }
    public function index()
    {
        //
    $like_List = Like::with([
            'odai',
            'answer.user',
        ])
        ->where('user_id', auth()->id())
        ->whereHas('odai', function ($q) {
            $q->where('state', 'Closed');
        })
        ->orderByDesc(
            Odai::select('answer_start')
                ->whereColumn('odais.id', 'likes.odai_id')
        )
        ->paginate(20);

    return view('likePage', compact('like_List'));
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
    public function store(StorelikeRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(like $like)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(like $like)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatelikeRequest $request, like $like)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(like $like)
    {
        //
    }
}
