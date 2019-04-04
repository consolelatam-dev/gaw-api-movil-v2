<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ValidateAbleTrait;

class EditarInscripcionRequest extends FormRequest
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
            'idficha' => 'required',
            'ciclo_grado_id' => 'sometimes|required|numeric',
            'carnet' => 'string',
            'es_becado' => 'numeric|between:0,1',
            'estado' => 'numeric|between:1,3',
            'observaciones_edicion_ficha' => 'required'
        ];
    }
}
