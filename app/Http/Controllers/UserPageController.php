<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Answer;

class UserPageController extends Controller
{
    //
    public function index(Request $request)
    {
        //
        $validated = $request->validate([
        'userId' => ['required', 'integer', 'exists:users,id'],
    ]);
        if((integer)$validated['userId'] === auth()->id()){
            return redirect('pastAnswers');
        }
        $data = [
              'answers' => Answer::with(['odai', 'user'])
              ->where('user_id', $validated['userId'])
              ->whereHas('odai', fn ($q) => $q->where('state', 'Closed'))
              ->orderBy('updated_at')
              ->paginate(20),
            ];
        

        return view('userPage',$data);
    }
}
