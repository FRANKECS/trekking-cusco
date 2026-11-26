<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'documento'        => ['required', 'string', 'min:6', 'max:20', 'unique:clientes,documento'],
            'nombres'          => ['required', 'string', 'max:100'],
            'apellidos'        => ['required', 'string', 'max:100'],
            'nacionalidad'     => ['required', 'string', 'max:60'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->format('Y-m-d')],
            'telefono'         => ['nullable', 'string', 'max:25'],
            'correo'           => ['nullable', 'email', 'max:120'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'                         => 'El campo :attribute es obligatorio.',
            'min'                              => 'El campo :attribute debe tener al menos :min caracteres.',
            'max'                              => 'El campo :attribute admite hasta :max caracteres.',
            'email'                            => 'Ingrese un correo electrónico válido.',
            'documento.unique'                 => 'Ya existe un cliente registrado con este documento.',
            'fecha_nacimiento.date'            => 'Ingrese una fecha de nacimiento válida.',
            'fecha_nacimiento.before_or_equal' => 'El cliente debe ser mayor de 18 años para alquilar equipos.',
        ];
    }

    public function attributes(): array
    {
        return [
            'documento'        => 'documento (DNI o Pasaporte)',
            'fecha_nacimiento' => 'fecha de nacimiento',
            'telefono'         => 'teléfono',
            'correo'           => 'correo electrónico',
        ];
    }
}