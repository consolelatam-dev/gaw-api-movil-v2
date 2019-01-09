<?php

namespace App\Http\Requests;

use App\Traits\ValidateAbleTrait;
use Illuminate\Foundation\Http\FormRequest;

class MunicipiosRequestUpdate extends FormRequest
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
            'departamento_id' => 'sometimes|required|numeric',
            'descripcion'     => 'sometimes|required|string|min:2|max:150',
        ];
    }
}
