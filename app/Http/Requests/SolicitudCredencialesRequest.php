<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SolicitudCredencialesRequest extends FormRequest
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
            'tipousuario' => 'required|numeric|between:1,2',
            //'identificacion' => '',
            'first_name' => 'required|alpha_spaces|min:2|max:50',
            'last_name' => 'required|alpha_spaces|min:2|max:50',
            'email' => 'required|email',
            'telefonos' => 'digits_between:8,17',
            'fecha_nacimiento' => 'date_format:"d-m-Y"',
            //'comentario_usuario' => ''
        ];
    }
}
