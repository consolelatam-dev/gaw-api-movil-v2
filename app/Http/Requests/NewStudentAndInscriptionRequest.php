<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use App\Traits\ValidateAbleTrait;

class NewStudentAndInscriptionRequest extends FormRequest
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

    public function sanitize()
    {
        $this->merge([
            'parents' => json_decode($this->input('parents'), true)
        ]);
        return $this->all();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'parents' => 'required|json',
            //'parents.uuid' => 'present|required',
            'municipio_id' => 'required|numeric',
            'first_name' => 'required|alpha_spaces|min:2|max:50',
            'last_name' => 'required|alpha_spaces|min:2|max:50',
            'fecha_nacimiento' => 'required|date_format:"d-m-Y"',
            'email' => 'email|unique:users',
            'telefonos' => 'string',
            'direccion' => 'string|between:2,150',
            'genero' => 'required|numeric|between:0,1',
            'datos_varios' => 'string|between:1,2000',
            'ciclo_grado_id' => 'required|numeric',
            'es_becado' => 'numeric|between:0,1'
        ];
    }
}
