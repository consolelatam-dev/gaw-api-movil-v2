<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use App\Traits\ValidateAbleTrait;

class UserRequestStoreStudent extends FormRequest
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
            'user_id' => 'required|numeric',
            'municipio_id' => 'required|numeric',
            'first_name' => 'required|alpha_spaces|min:2|max:50', 
            'last_name' => 'required|alpha_spaces|min:2|max:50',
            'fecha_nacimiento' => 'required|date_format:"d-m-Y"',
            'telefonos' => 'digits_between:8,16',
            'direccion' => 'string|between:4,75',
            'genero' => 'required|numeric|between:0,1',
            'religion' => 'alpha_spaces|min:2|max:100',
            'datos_varios' => 'json' 
        ];
    }
}
