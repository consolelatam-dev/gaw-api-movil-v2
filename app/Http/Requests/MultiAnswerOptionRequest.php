<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MultiAnswerOptionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'multi_answer_question_id' => 'required|numeric',
            'content' => 'required|max:255',
            'is_right' => 'nullable|boolean',
        ];
    }
}
