<?php

namespace App\Http\Requests;

use App\Models\PersonalAlmacen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePersonalAlmacenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dni'             => ['required', 'digits:8', 'unique:personal_almacen,dni'],
            'codigo_empleado' => ['required', 'string', 'max:20', 'unique:personal_almacen,codigo_empleado'],
            'nombres'         => ['required', 'string', 'max:100'],
            'apellidos'       => ['required', 'string', 'max:100'],
            'turno'           => ['required', Rule::in(PersonalAlmacen::TURNOS)],
            'user_id'         => [
                'nullable',
                'unique:personal_almacen,user_id',
                Rule::exists('users', 'id')->where('rol', 'almacen'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required'               => 'El campo :attribute es obligatorio.',
            'max'                    => 'El campo :attribute admite hasta :max caracteres.',
            'dni.digits'             => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique'             => 'Ya existe un trabajador con este DNI.',
            'codigo_empleado.unique' => 'Este código de empleado ya está registrado.',
            'turno.in'               => 'Seleccione un turno válido de la lista.',
            'user_id.exists'         => 'La cuenta elegida no tiene rol de almacén.',
            'user_id.unique'         => 'Esa cuenta ya está vinculada a otro trabajador.',
        ];
    }

    public function attributes(): array
    {
        return [
            'dni'             => 'DNI',
            'codigo_empleado' => 'código de empleado',
            'user_id'         => 'cuenta de usuario',
        ];
    }
}