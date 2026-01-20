<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Odai;
class HistoryController extends Controller
{
    //

    public function index()
    {
        //
        return view('history',['closedOdais'
         => Odai::query()
         ->where('state','Closed')
         ->whereNotNull('voting_deadline')
         ->orderBy('answer_start','desc')
         ->paginate(20)
    ]);
    }
}
