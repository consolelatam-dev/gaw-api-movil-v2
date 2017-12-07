<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ValidateAbleTrait;

class SolicitudCredencialesAsignarUsuarioRequest extends FormRequest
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
            'codigo_solicitud' => 'required|string',
            'password' => 'required|string|between:6,64|confirmed:password_confirmation'
        ];
    }
}
