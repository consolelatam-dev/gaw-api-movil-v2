<?php

namespace App\Http\Requests;

use App\Traits\ResponseStandardization;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class MultiAnswerQuestionRequest extends FormRequest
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
            'title' => 'required|max:64',
            'description' => 'nullable|max:255',
            'quiz_id' => 'required|numeric',
            'value' => 'required|numeric'
        ];
    }

    function formatErrors(Validator $validator)
    {
        return $this->formValidatorFormat($validator);
    }
}
