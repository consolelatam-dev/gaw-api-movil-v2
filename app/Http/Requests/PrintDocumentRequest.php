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
            'document' => 'required|exists:print_documentos,cod_documento',
            'code' => 'required|exists:print_equipo_servicio_clave,cod_equipo'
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
