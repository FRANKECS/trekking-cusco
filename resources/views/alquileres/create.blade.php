@extends('layouts.app')

@section('title', 'Registrar Alquiler')

@section('content')
    <h2>Registrar Nuevo Alquiler</h2>

    <article>
        <form method="POST" action="{{ route('alquileres.store') }}">
            @csrf

            <div class="grid">
                <label>
                    Cliente Turista *
                    <select name="cliente_id" required>
                        <option value="">-- Seleccionar cliente --</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" @selected(old('cliente_id') == $cliente->id)>
                                {{ $cliente->documento }} · {{ $cliente->apellidos }}, {{ $cliente->nombres }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Personal de Almacén (Solo Activos) *
                    <select name="personal_almacen_id" required>
                        <option value="">-- Seleccionar personal --</option>
                        @foreach($personalActivo as $trabajador)
                            <option value="{{ $trabajador->id }}" @selected(old('personal_almacen_id') == $trabajador->id)>
                                {{ $trabajador->codigo_empleado }} · {{ $trabajador->apellidos }}, {{ $trabajador->nombres }} ({{ $trabajador->turno }})
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="grid">
                <label>
                    Fecha y Hora de Salida *
                    <input type="datetime-local" name="fecha_salida" value="{{ old('fecha_salida', now()->format('Y-m-d\TH:i')) }}" required>
                </label>

                <label>
                    Fecha y Hora de Retorno *
                    <input type="datetime-local" name="fecha_retorno" value="{{ old('fecha_retorno', now()->addDays(3)->format('Y-m-d\TH:i')) }}" required>
                </label>

                <label>
                    Estado Inicial *
                    <select name="estado" required>
                        <option value="reservado" @selected(old('estado') === 'reservado')>Reservado</option>
                        <option value="entregado" @selected(old('estado', 'entregado') === 'entregado')>Entregado</option>
                    </select>
                </label>
            </div>

            <label>
                Detalle de Equipos Alquilados *
                <textarea name="equipo_detalle" rows="3" placeholder="Ej. 1 Carpa 4 estaciones Doite, 2 bolsas de dormir -10°C, 2 pares de bastones de trekking..." required maxlength="1000">{{ old('equipo_detalle') }}</textarea>
            </label>

            <div class="acciones">
                <button type="submit">Guardar Alquiler</button>
                <a href="{{ route('alquileres.index') }}" role="button" class="secondary">Cancelar</a>
            </div>
        </form>
    </article>
@endsection