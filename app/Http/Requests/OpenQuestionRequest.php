<?php

namespace App\Http\Requests;

use App\Traits\ResponseStandardization;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class OpenQuestionRequest extends FormRequest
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
            'description' => 'max:255|nullable',
            'value' => 'required|numeric'
        ];
    }

    function formatErrors(Validator $validator)
    {
        return $this->formValidatorFormat($validator);
    }
}
