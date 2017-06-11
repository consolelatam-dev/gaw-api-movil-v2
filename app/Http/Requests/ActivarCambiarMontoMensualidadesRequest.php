<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ValidateAbleTrait;

class ActivarCambiarMontoMensualidadesRequest extends FormRequest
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
            'ultimo_mes' => 'required|numeric|between:1,12',
            'cambiar_monto_mes' => 'numeric|between:0,1',
            'nuevo_monto' => 'required_if:cambiar_monto_mes,1|numeric'
        ];
    }
}
