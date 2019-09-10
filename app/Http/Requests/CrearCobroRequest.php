<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use App\Traits\ValidateAbleTrait;

class CrearCobroRequest extends FormRequest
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
            'id_ficha' => 'required|string',
            'recibo_lineas' => 'required|json',
            'id_documento' => 'required|exists:PRINT_DOCUMENTOS,cod_documento'
        ];
    }

    public function attributes()
    {
        return [
            'id_documento' => 'tipo de documento'
        ];
    }

    public function messages()
    {
        return [
            'id_documento.required' => 'El :attribute es obligatorio.',
            'id_documento.exists' => 'El :attribute aun no esta registrado.'
        ];
    }
}
