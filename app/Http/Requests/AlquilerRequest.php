<?php

namespace App\Http\Requests;

use App\Models\Alquiler;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class AlquilerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('fecha') && $this->filled('hora')) {
            $this->merge([
                'fecha_salida' => $this->input('fecha') . ' ' . $this->input('hora'),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'cliente_id'          => ['required', 'exists:clientes,id'],
            'personal_almacen_id' => ['required',
                Rule::exists('personal_almacen', 'id')->where('activo', true)],
            'fecha'               => ['required', 'date_format:Y-m-d'],
            'hora'                => ['required', Rule::in(Alquiler::turnos())],
            'fecha_salida'        => ['sometimes', 'date', 'after:now'],
            'equipo_detalle'      => ['required', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'cliente_id.required'          => 'Selecciona un cliente.',
            'cliente_id.exists'            => 'El cliente seleccionado no existe.',
            'personal_almacen_id.required' => 'Selecciona un encargado de almacén.',
            'personal_almacen_id.exists'   => 'El encargado no existe o está inactivo y no puede atender entregas.',
            'fecha.required'               => 'Elige la fecha del alquiler.',
            'fecha.date_format'            => 'La fecha no tiene un formato válido.',
            'hora.required'                => 'Elige la hora de entrega.',
            'hora.in'                      => 'Selecciona una hora de la lista (08:00 a 11:30, cada 30 minutos).',
            'fecha_salida.date'            => 'La fecha y hora no son válidas.',
            'fecha_salida.after'           => 'El alquiler debe programarse en una fecha y hora futura.',
            'equipo_detalle.required'      => 'Escribe el detalle del equipo a alquilar.',
            'equipo_detalle.max'           => 'El detalle del equipo no puede pasar de 200 caracteres.',
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $inicio = Carbon::parse($this->input('fecha_salida'));
                $fin    = $inicio->copy()->addMinutes(Alquiler::DURACION_MINUTOS);
                $actual = $this->route('alquiler')?->id;

                $encargadoOcupado = Alquiler::query()
                    ->where('personal_almacen_id', $this->input('personal_almacen_id'))
                    ->when($actual, fn ($q) => $q->where('id', '!=', $actual))
                    ->queSeCruzan($inicio, $fin)
                    ->exists();

                if ($encargadoOcupado) {
                    $validator->errors()->add('hora',
                        'El encargado ya tiene un alquiler programado en ese horario.');
                }

                $clienteOcupado = Alquiler::query()
                    ->where('cliente_id', $this->input('cliente_id'))
                    ->when($actual, fn ($q) => $q->where('id', '!=', $actual))
                    ->queSeCruzan($inicio, $fin)
                    ->exists();

                if ($clienteOcupado) {
                    $validator->errors()->add('hora',
                        'El cliente ya tiene otro alquiler programado en ese horario.');
                }
            },
        ];
    }
}