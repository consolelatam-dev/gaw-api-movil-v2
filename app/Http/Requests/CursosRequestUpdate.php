<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use App\Traits\ValidateAbleTrait;

class CursosRequestUpdate extends FormRequest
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
            'nombre' => 'sometimes|required|string|min:4|max:100',
            'descripcion'  => 'sometimes|string|min:4|max:250',
            'afecta_promedio' => 'sometimes|numeric|between:0,1',
            'activo' => 'sometimes|numeric|between:0,1'
        ];
    }
}
