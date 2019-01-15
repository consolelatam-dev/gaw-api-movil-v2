<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ValidateAbleTrait;

class UserRequestStore extends FormRequest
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
            'municipio_id' => 'required|numeric',
            'first_name' => 'required|alpha_spaces|min:2|max:50', 
            'last_name' => 'required|alpha_spaces|min:2|max:50',
            'email' => 'required_with:role,1,2|email|unique:users', 
            'password' => 'required_with:role,1,2|string|between:6,64|confirmed',
            'fecha_nacimiento' => 'required|date_format:"d-m-Y"',
            'telefonos' => 'string',
            'direccion' => 'string|between:4,75',
            'cui' => 'required_with:role,1,2,3,4|digits_between:13,13|unique:users',
            'no_igss' => 'nullable|required_with:role,1,2,3,4|digits_between:12,13',
            'foto' => 'image|mimes:jpeg,png|between:10,1000',
            'genero' => 'required|numeric|between:0,1',
            'religion' => 'alpha_spaces|min:2|max:100',
            'datos_varios' => 'json',
            'role' => 'numeric|between:1,5'
        ];
    }
}
