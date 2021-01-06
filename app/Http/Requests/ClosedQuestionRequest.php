<?php

namespace App\Http\Requests;

use App\Traits\ResponseStandardization;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class ClosedQuestionRequest extends FormRequest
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
            'quiz_id' => 'required|numeric',
            'title' => 'required|max:64',
            'description' => 'nullable|max:255',
            'value' => 'required|numeric',
            'strict' => 'required|boolean',
            'correct_answer' => 'required|max:255'
        ];
    }

    function formatErrors(Validator $validator)
    {
        return $this->formValidatorFormat($validator);
    }
}
