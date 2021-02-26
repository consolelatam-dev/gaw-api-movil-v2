<?php

namespace App\Http\Requests;

use App\Traits\ResponseStandardization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

class CourseUnitRequest extends FormRequest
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
            'teacher_course_id' => 'required',
            'name' => 'max:64',
            'description' => 'max:255',
            'status' => 'nullable|numeric',
            'value' => 'required|numeric',
            'percentage' => 'required|numeric',
            'course_unit_note' => 'required',
            'open' => 'boolean'
        ];
    }

    function formatErrors(Validator $validator)
    {
        return $this->formValidatorFormat($validator);
    }
}
