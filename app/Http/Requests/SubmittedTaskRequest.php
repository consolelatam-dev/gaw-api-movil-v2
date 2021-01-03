<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmittedTaskRequest extends FormRequest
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
            'task_id' => 'numeric|required',
            'user_id' => 'numeric|required',
            'mime' => 'required|max:128',
            'file' => 'file|required'
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'mime' => $this->file('file')->getMimeType()
        ]);
    }
}
