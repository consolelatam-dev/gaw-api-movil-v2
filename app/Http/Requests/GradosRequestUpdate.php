<?php

namespace App\Http\Requests;

use App\Establecimiento\NivelesDelCliente;
use Illuminate\Foundation\Http\FormRequest;

use App\Traits\ValidateAbleTrait;

class GradosRequestUpdate extends FormRequest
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
            'nombre' => 'sometimes|required|string|min:2|max:150',
            'descripcion' => 'sometimes|string|min:2|max:250',
            'nivel' => 'sometimes|required|numeric|max:' . NivelesDelCliente::ultimo(session('PARAMETROS')),
            'activo' => 'sometimes|numeric|between:0,1',
            'acepta_menores' => 'sometimes|numeric|between:0,1',
            'es_semestral' => 'sometimes|numeric|between:0,1',
            'min_cursos_perder' => 'numeric|between:1,12|required',
            'cantidad_ingreso_notas' => 'numeric|between:1,4|required'
        ];
    }
}
