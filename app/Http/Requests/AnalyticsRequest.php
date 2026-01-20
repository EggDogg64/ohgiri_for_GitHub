<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Answer;
use Illuminate\Support\Facades\Auth;

class AnalyticsRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->path() !== 'analytics') {
            return false;
        }

        $answerId = $this->input('answerId');
        if (!$answerId) {
            return false;
        }

        return Answer::where('id', $answerId)
            ->where('user_id', Auth::id())
            ->exists();
    }

    public function rules(): array
    {
        return [
            'answerId' => ['required', 'integer', 'exists:answers,id'],
        ];
    }
}
