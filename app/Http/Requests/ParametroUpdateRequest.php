<?php

namespace App\Http\Requests;

use App\Traits\ValidateAbleTrait;
use Illuminate\Foundation\Http\FormRequest;

class ParametroUpdateRequest extends FormRequest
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
            'parametro' => 'sometimes|required',
            'valor' => 'sometimes|required',
        ];
    }
}
