<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Odai;
use App\Http\Requests\createOdaiRequest;
class AdminOdaiController extends Controller
{
    //
    public function index(){
        return view('admin.createOdai');
    }

    public function create(createOdaiRequest $request){

    // バリデーション済みデータを取得
    $data = $request->validated();

    $media_path = null; 
    // --- ① type が text の場合 ---
    if ($data['type'] === 'text') {
        $type = 'text';
        $content = $data['content'];
        $media_path = null;   // 画像なら削除
    }

    // --- ② type が image の場合 ---
    if ($data['type'] === 'image') {
        $type = 'image';
        $content = null;

        if ($request->hasFile('media')) {


            // 新しい画像を保存
            $path = $request->file('media')->store('test_images', 'public');

            $media_path = $path;
        }
    }
    $answer_start  = $data['answer_start'] ?? null;
    $answer_deadline  = $data['answer_deadline'] ?? null;
    $voting_deadline  = $data['voting_deadline'] ?? null;

    Odai::create([
    'type' => $type,
    'content' => $content,
    'media_path' => $media_path,
    'state' => 'Unused',
    'answer_start' => $answer_start,
    'answer_deadline' => $answer_deadline,
    'voting_deadline' => $voting_deadline,
    ]);
  

    return redirect()->route('admin.odaiList');




    }
}
