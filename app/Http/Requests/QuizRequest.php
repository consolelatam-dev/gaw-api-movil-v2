<?php

namespace App\Http\Requests;

use App\Traits\ResponseStandardization;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class QuizRequest extends FormRequest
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
            'topic_id' => 'required',
            'title' => 'required|max:64',
            'description' => 'nullable|max:255',
            'value' => 'required|numeric',
            'timing' => 'nullable',
            'active_since' => 'required|date',
            'active_until' => 'required|date',
            'random_questions' => 'nullable|boolean',
            'show_rating' => 'nullable|boolean'
        ];
    }

    function formatErrors(Validator $validator)
    {
        return $this->formValidatorFormat($validator);
    }
}
