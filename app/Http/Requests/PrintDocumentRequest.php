<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use App\Traits\ValidateAbleTrait;

class PrintDocumentRequest extends FormRequest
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
            'document' => 'required|exists:PRINT_DOCUMENTOS,cod_documento',
            'code' => 'required|exists:PRINT_EQUIPO_SERVICIO_CLAVE,cod_equipo'
        ];
    }

    public function attributes()
    {
        return [
            'document' => 'tipo de documento',
            'code' => 'codigo de impresora'
        ];
    }

    public function messages()
    {
        return [
            'document.required' => 'El :attribute es obligatorio.',
            'document.exists' => 'El :attribute aun no esta registrado.',
            'code.required' => 'El :attribute es obligatorio.',
            'code.exists' => 'El :attribute aun no esta registrado.'
        ];
    }
}
