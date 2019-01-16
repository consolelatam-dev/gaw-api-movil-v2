<?php

namespace App\Http\Requests;

use App\Traits\ValidateAbleTrait;
use Illuminate\Foundation\Http\FormRequest;

class UserRequestUpdate extends FormRequest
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
            'municipio_id'     => 'sometimes|required|numeric',
            'first_name'       => 'sometimes|required|alpha_spaces|min:2|max:50',
            'last_name'        => 'sometimes|required|alpha_spaces|min:2|max:50',
            'email'            => 'sometimes|required_with:role,1,2|email|nullable',
            'password'         => 'sometimes|required_with:role,1,2|string|between:6,64|confirmed',
            'fecha_nacimiento' => 'sometimes|required|date_format:"d-m-Y"',
            'telefonos'        => 'sometimes|string',
            'direccion'        => 'sometimes|string|between:4,75',
            'cui'              => 'sometimes|digits_between:13,13|required_with:role,1,2,3,6',
            'no_igss'          => 'sometimes|digits_between:12,13',
            'foto'             => 'sometimes|image|mimes:jpeg,png|between:10,1000',
            'genero'           => 'sometimes|required|numeric|between:0,1',
            'religion'         => 'sometimes|alpha_spaces|min:2|max:100',
            'datos_varios'     => 'sometimes|json',
            'role'             => 'sometimes|numeric|between:1,5',
            'user_id'          => 'sometimes|required_if:role,5|numeric',
            'carnet'           => 'sometimes|required_if:role,5|nullable',
        ];
    }
}
