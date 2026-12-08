<?php

namespace App\Http\Requests;

use App\Establecimiento\NivelesDelCliente;
use Illuminate\Foundation\Http\FormRequest;

use App\Traits\ValidateAbleTrait;

class CargosRequestStore extends FormRequest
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
            'descripcion' => 'required|string|min:4|max:100',
            'monto' => 'required|numeric',
            'aplica_becados' => 'numeric|between:0,1',
            'monto_becado' => 'required_if:aplica_becados,1|numeric',
            'mes_pago' => 'required_if:es_cargo,1|numeric|max:12',
            'tipo_cargo' => 'required_if:es_cargo,1|numeric|between:0,2',
            'nivel_aplica.*' => 'numeric|max:' . NivelesDelCliente::ultimo(session('PARAMETROS')),
            'activo' => 'numeric|between:0,1',
            'es_promocion' => 'numeric|between:0,1',
            'fecha_inicia_promo' => 'required_if:es_promocion,1|date_format:"d-m-Y"',
            'fecha_fin_promo' => 'required_if:es_promocion,1|date_format:"d-m-Y"',
            //'id_cargo_sin_promo' => 'required_if:es_promocion,1|numeric'
            'aplicar_moratoria' => 'numeric|between:0,1',
            'dia_vencimiento_pago' => 'required_if:aplicar_moratoria,1|numeric|between:1,31',
            'frecuencia_moratoria' => 'required_if:aplicar_moratoria,1|numeric|between:1,4',
            'monto_frecuencia' => 'required_if:aplicar_moratoria,1|numeric'
        ];
    }
}
