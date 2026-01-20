<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreanswerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->path() === '/';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'odai_id' => [
                'required',
                'exists:odais,id',
                function ($attribute, $value, $fail) {
                    $odai = \App\Models\Odai::find($value);

                    if (!$odai) {
                        return $fail('指定されたお題が存在しません。');
                    }

                    // due_date が null の扱いを明示（例：null は「締切なし」で許可する）
                    if (is_null($odai->answer_deadline)) {
                        return; // 締切なし → 通過させる
                    }

                    // 現在日時と比較
                    if ($odai->answer_deadline <= now()) {
                        return $fail('このお題の回答受付は終了しています。');
                    }
                },
            ],
            'content' => 'required|max:255',
        ];
    }
}
