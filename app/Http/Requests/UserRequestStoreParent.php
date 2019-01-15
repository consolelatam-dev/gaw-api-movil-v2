<?php

namespace App\Http\Requests;

use App\Traits\ValidateAbleTrait;
use Illuminate\Foundation\Http\FormRequest;

class UserRequestStoreParent extends FormRequest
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
            'municipio_id'     => 'numeric',
            'first_name'       => 'required|alpha_spaces|min:2|max:50',
            'last_name'        => 'required|alpha_spaces|min:2|max:50',
            'fecha_nacimiento' => 'date_format:"d-m-Y"',
            'email'            => 'email|unique:users',
            'cui'              => 'required|digits_between:13,13|unique:users',
            'no_igss'          => 'digits_between:12,13',
            'telefonos'        => 'string',
            'direccion'        => 'string|between:4,75',
            'genero'           => 'required|numeric|between:0,1',
            'carnet'           => 'nullable',
        ];
    }
}
