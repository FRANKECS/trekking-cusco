@extends('layouts.app')

@section('title', 'Editar Alquiler')

@section('content')
    <h2>Editar Alquiler #{{ $alquiler->id }}</h2>

    <article>
        <form method="POST" action="{{ route('alquileres.update', $alquiler) }}">
            @csrf
            @method('PUT')

            <div class="grid">
                <label>
                    Cliente Turista *
                    <select name="cliente_id" required>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" @selected(old('cliente_id', $alquiler->cliente_id) == $cliente->id)>
                                {{ $cliente->documento }} · {{ $cliente->apellidos }}, {{ $cliente->nombres }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Personal de Almacén *
                    <select name="personal_almacen_id" required>
                        @foreach($personalActivo as $trabajador)
                            <option value="{{ $trabajador->id }}" @selected(old('personal_almacen_id', $alquiler->personal_almacen_id) == $trabajador->id)>
                                {{ $trabajador->codigo_empleado }} · {{ $trabajador->apellidos }}, {{ $trabajador->nombres }} {{ $trabajador->activo ? '' : '(Inactivo)' }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="grid">
                <label>
                    Fecha y Hora de Salida *
                    <input type="datetime-local" name="fecha_salida" value="{{ old('fecha_salida', $alquiler->fecha_salida?->format('Y-m-d\TH:i')) }}" required>
                </label>

                <label>
                    Fecha y Hora de Retorno *
                    <input type="datetime-local" name="fecha_retorno" value="{{ old('fecha_retorno', $alquiler->fecha_retorno?->format('Y-m-d\TH:i')) }}" required>
                </label>

                <label>
                    Estado *
                    <select name="estado" required>
                        @foreach(['reservado' => 'Reservado', 'entregado' => 'Entregado', 'cancelado' => 'Cancelado'] as $valor => $etiqueta)
                            <option value="{{ $valor }}" @selected(old('estado', $alquiler->estado) === $valor)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <label>
                Detalle de Equipos Alquilados *
                <textarea name="equipo_detalle" rows="3" required maxlength="1000">{{ old('equipo_detalle', $alquiler->equipo_detalle) }}</textarea>
            </label>

            <div class="acciones">
                <button type="submit">Actualizar Alquiler</button>
                <a href="{{ route('alquileres.index') }}" role="button" class="secondary">Cancelar</a>
            </div>
        </form>
    </article>
@endsection