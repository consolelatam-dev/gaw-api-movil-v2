<?php

namespace App\Http\Requests;

use App\Establecimiento\NivelesDelCliente;
use Illuminate\Foundation\Http\FormRequest;

use App\Traits\ValidateAbleTrait;

class GradosRequestStore extends FormRequest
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
            //'nombre' => 'required|unique:grados|string|min:2|max:150',
            'nombre' => 'required|string|min:2|max:150',
            'descripcion' => 'string|min:2|max:250',
            'nivel' => 'required|numeric|max:' . NivelesDelCliente::ultimo(session('PARAMETROS')),
            'activo' => 'numeric|between:0,1',
            'acepta_menores' => 'numeric|between:0,1',
            'es_semestral' => 'numeric|between:0,1' ,
            'min_cursos_perder' => 'numeric|between:1,12|required',
            'cantidad_ingreso_notas' => 'numeric|between:1,4|required'
        ];
    }
}
