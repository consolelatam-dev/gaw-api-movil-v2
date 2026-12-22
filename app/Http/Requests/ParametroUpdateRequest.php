<?php

namespace App\Http\Requests;

use App\Traits\ValidateAbleTrait;
use Illuminate\Foundation\Http\FormRequest;

class ParametroUpdateRequest extends FormRequest
{
    use ValidateAbleTrait;

    /** Los de la ventana "Editar ajustes". Ningún otro parámetro se cambia desde la web. */
    const AJUSTES = [
        'DECIMALES_REPORTE_NOTAS',
        'ENCABEZADO_REPORTES',
        'IMPRIMIR_RECIBO',
        'NOTAS_PROMEDIO',
        'NOTAS_RECUPERACION',
        'NOTAS_OBSERVACIONES',
        'NOTAS_FIRMA_SELLO',
        'FORMATO_SOLVENCIA',
        'CONFIGURACION_BOLETA_NOTA',
    ];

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
            'parametro' => 'required|in:' . implode(',', self::AJUSTES),
            'valor' => 'sometimes|required',
        ];
    }
}
