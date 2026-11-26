<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdatePersonalAlmacenRequest extends StorePersonalAlmacenRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();
        $id = $this->route('personalAlmacen');

        $reglas['dni'] = [
            'required',
            'digits:8',
            Rule::unique('personal_almacen', 'dni')->ignore($id),
        ];

        $reglas['codigo_empleado'] = [
            'required',
            'string',
            'max:20',
            Rule::unique('personal_almacen', 'codigo_empleado')->ignore($id),
        ];

        $reglas['user_id'] = [
            'nullable',
            Rule::unique('personal_almacen', 'user_id')->ignore($id),
            Rule::exists('users', 'id')->where('rol', 'almacen'),
        ];

        return $reglas;
    }
}