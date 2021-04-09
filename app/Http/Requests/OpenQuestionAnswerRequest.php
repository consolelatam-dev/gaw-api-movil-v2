<?php

namespace App\Http\Requests;

use App\Traits\ResponseStandardization;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class OpenQuestionAnswerRequest extends FormRequest
{
    use ResponseStandardization;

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
            'open_question_id' => 'required|numeric',
            'assigned_quiz_id' => 'required|numeric',
            'answer' => 'nullable|max:255',
            'score' => 'nullable|numeric',
            'commentary' => 'nullable'
        ];
    }

    function formatErrors(Validator $validator)
    {
        return $this->formValidatorFormat($validator);
    }
}
