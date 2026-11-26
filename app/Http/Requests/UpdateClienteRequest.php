<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateClienteRequest extends StoreClienteRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();

        $reglas['documento'] = [
            'required',
            'string',
            'min:6',
            'max:20',
            Rule::unique('clientes', 'documento')->ignore($this->route('cliente')),
        ];

        return $reglas;
    }
}