<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use App\Traits\ValidateAbleTrait;

class CargosRequestUpdate extends FormRequest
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
            'descripcion' => 'sometimes|required|string|min:4|max:100',
            'monto' => 'sometimes|required|numeric',
            'aplica_becados' => 'sometimes|numeric|between:0,1',
            'monto_becado' => 'sometimes|required_if:aplica_becados,1|numeric',
            'mes_pago' => 'sometimes|required_if:es_cargo,1|numeric|max:12',
            'tipo_cargo' => 'sometimes|required_if:es_cargo,1|numeric|between:0,2',
            'activo' => 'sometimes|numeric|between:0,1',
            'es_promocion' => 'sometimes|numeric|between:0,1',
            'fecha_inicia_promo' => 'sometimes|required_if:es_promocion,1|date_format:"d-m-Y"',
            'fecha_fin_promo' => 'sometimes|required_if:es_promocion,1|date_format:"d-m-Y"',
            'id_cargo_sin_promo' => 'sometimes|required_if:es_promocion,1|numeric',
            'nivel_aplica' => 'sometimes|required_if:es_cargo,1|numeric|max:10',
            'es_cargo' => 'sometimes|numeric|between:0,1'
        ];
    }
}
