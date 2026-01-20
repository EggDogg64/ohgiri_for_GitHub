<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
class StoreodaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        // このページだけ許可
        return $this->path() === 'admin/odaiEdit';
    }

    public function rules(): array
    {
        return [

            // type 必須：text か image
            'odaiId' => [
                      'required',
                      'integer',
                       Rule::exists('odais', 'id'),],
                       
            'type' => ['required', Rule::in(['text', 'image'])],


            // type=text のときのみ必須・255文字以内
            'content' => [
                'nullable',
                'max:255',
                function ($attr, $value, $fail) {
                    if ($this->type === 'text' && empty($value)) {
                        $fail('テキストの場合は content を入力してください。');
                    }
                }
            ],


            // type=image のときのみ必須
            'media' => [
                'nullable',
                'image',
                function ($attr, $value, $fail) {
                    if ($this->type === 'image' && !$value) {
                        $fail('画像タイプの場合は media を選択してください。');
                    }
                },
            ],


            // 期限系
            'answer_start' => ['nullable', 'date'],
            'answer_deadline' => ['nullable', 'date'],
            'voting_deadline' => ['nullable', 'date'],
        ];
    }


public function withValidator($validator)
{
    $validator->after(function ($validator) {

        $start  = $this->answer_start ? Carbon::parse($this->answer_start) : null;
        $answer = $this->answer_deadline ? Carbon::parse($this->answer_deadline) : null;
        $voting = $this->voting_deadline ? Carbon::parse($this->voting_deadline) : null;

        $now = now();

        $anySet = $start || $answer || $voting;

        // --- 1) どれか入力されている → 全部必須 ---
        if ($anySet) {
            if (!$start) {
                $validator->errors()->add('answer_start', '開始日時を入力してください。');
            }
            if (!$answer) {
                $validator->errors()->add('answer_deadline', '回答期限を入力してください。');
            }
            if (!$voting) {
                $validator->errors()->add('voting_deadline', '投票期限を入力してください。');
            }
        }

        if (!$start || !$answer || !$voting) {
            return;
        }

        // --- 2) 順序チェック ---
        if ($start <= $now) {
            $validator->errors()->add('answer_start', '開始日時は現在より未来にしてください。');
        }

        if ($answer <= $start) {
            $validator->errors()->add('answer_deadline', '回答期限は開始日時より未来にしてください。');
        }

        if ($voting <= $answer) {
            $validator->errors()->add('voting_deadline', '投票期限は回答期限より未来にしてください。');
        }
    });
}
}
