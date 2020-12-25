<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnitRequest extends FormRequest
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
            'teacher_course_id' => 'required',
            'name' => 'max:64',
            'description' => 'max:255',
            'status' => 'nullable|numeric',
            'value' => 'required|numeric',
            'percentage' => 'required|numeric',
            'unit_note' => 'required',
            'open' => 'boolean'
        ];
    }
}
