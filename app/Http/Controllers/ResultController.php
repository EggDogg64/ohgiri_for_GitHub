<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreResultRequest;
use App\Http\Requests\UpdateResultRequest;
use App\Models\Answer;
use App\Models\Result;
use App\Models\PerformanceStats;
use App\Models\Vote;
use Illuminate\Http\Request;
class ResultController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $odaiId = $request->odaiId;
       
        $userId = auth()->id();

        $results = Result::with([
                'odai',
                'user',
                'answer' => function ($q) use ($userId) {
                    $q->withExists([
                        'like as is_liked' => fn ($q) =>
                            $q->where('user_id', $userId),
                    ]);
                },
            ])->where('odai_id',$odaiId)
            ->orderBy('rank','asc')->get();
          
        $data = ['results'=> $results, 'userId' => $userId];

        return view('results',$data);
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
    public function store(StoreResultRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Result $result)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Result $result)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateResultRequest $request, Result $result)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Result $result)
    {
        //
    }
}
