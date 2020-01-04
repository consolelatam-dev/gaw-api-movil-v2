<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ValidateAbleTrait;
class AsignarDocenteACursoRequest extends FormRequest
{

    use ValidateAbleTrait;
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
            'user_id' => 'required|numeric'
        ];
    }

    public function attributes()
    {
        return [
            'user_id' => 'Docente'
        ];
    }

    public function messages()
    {
        return [
            'user_id.required' => 'El :attribute es obligatorio.',
            'user_id.numeric' => 'El :attribute es obligatorio.'
        ];
    }
}
