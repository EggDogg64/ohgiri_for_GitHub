<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreodaiRequest;
use Illuminate\Http\Request;
use App\Models\Odai;
class OdaiEditController extends Controller
{
    //
    public function editOdai(Request $request){
        $validate_rule =[
            'odaiId' => ['required',
                        'integer',
                        function ($attribute, $value, $fail) {
                          $odai = Odai::find($value);

                           // 存在しない場合
                            if (!$odai) {
                                return $fail('指定された Odai が存在しません。');
                            }

                          
                        },
                        ]
                 ];
        $request ->validate($validate_rule);
        $data = ['odai' => Odai::find($request->odaiId)];  

        return view('admin.odaiEdit',$data);

    }

    public function store(StoreodaiRequest $request){

    // バリデーション済みデータを取得
    $data = $request->validated();

    // 更新対象の Odai を取得
    $odai = Odai::findOrFail($data['odaiId']);

    if($odai->state !== 'Unused'){
        return redirect()->route('admin.odaiList')->with('error', 'エラー：お題のstateがUnusedでないものを編集しようとしています！');
    }


    // --- ① type が text の場合 ---
    if ($data['type'] === 'text') {
        $odai->type = 'text';
        $odai->content = $data['content'];
        $odai->media_path = null;   // 画像なら削除
    }

    // --- ② type が image の場合 ---
    if ($data['type'] === 'image') {
        $odai->type = 'image';
        $odai->content = null;

        if ($request->hasFile('media')) {

            // 古い画像を削除する場合（任意）
            if ($odai->media_path && \Storage::exists($odai->media_path)) {
                \Storage::delete($odai->media_path);
            }

            // 新しい画像を保存
            $path = $request->file('media')->store('test_images', 'public');

            $odai->media_path = $path;
        }
    }
  

    // --- ③ 期限を更新 ---
    $odai->answer_start  = $data['answer_start'] ?? null;
    $odai->answer_deadline  = $data['answer_deadline'] ?? null;
    $odai->voting_deadline  = $data['voting_deadline'] ?? null;

    // 保存
    $odai->save();

   return redirect()->route('admin.odaiList')->with('success', 'Odai が更新されました！');




    }
}
