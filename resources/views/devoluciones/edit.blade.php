@extends('layouts.app')

@section('title', 'Editar Devolución')

@section('content')
    <h2>Editar Devolución #{{ $devolucion->id }}</h2>

    <article>
        <p>
            <strong>Alquiler Asociado:</strong> #{{ $devolucion->alquiler_id }} ·
            {{ $devolucion->alquiler?->cliente?->nombres }} {{ $devolucion->alquiler?->cliente?->apellidos }}
            ({{ $devolucion->alquiler?->cliente?->documento }})
        </p>

        <form method="POST" action="{{ route('devoluciones.update', $devolucion) }}">
            @csrf
            @method('PUT')

            <div class="grid">
                <label>
                    Estado del Equipo al Retorno *
                    <select name="estado_equipo" required>
                        @foreach(['Óptimo / Sin daños', 'Desgaste normal de ruta', 'Sucio / Requiere limpieza profunda', 'Daño leve reparable', 'Daño grave / Pieza faltante'] as $estado)
                            <option value="{{ $estado }}" @selected(old('estado_equipo', $devolucion->estado_equipo) === $estado)>{{ $estado }}</option>
                        @endforeach
                        @if(!in_array(old('estado_equipo', $devolucion->estado_equipo), ['Óptimo / Sin daños', 'Desgaste normal de ruta', 'Sucio / Requiere limpieza profunda', 'Daño leve reparable', 'Daño grave / Pieza faltante']))
                            <option value="{{ $devolucion->estado_equipo }}" selected>{{ $devolucion->estado_equipo }}</option>
                        @endif
                    </select>
                </label>

                <label>
                    Penalidad / Cargo Adicional (S/) *
                    <input type="number" name="penalidad" value="{{ old('penalidad', $devolucion->penalidad) }}" step="0.01" min="0" max="99999.99" required>
                </label>
            </div>

            <label>
                Observaciones / Detalle de Daños
                <textarea name="observaciones_danos" rows="3" maxlength="1000">{{ old('observaciones_danos', $devolucion->observaciones_danos) }}</textarea>
            </label>

            <div class="acciones">
                <button type="submit">Actualizar Devolución</button>
                <a href="{{ route('devoluciones.index') }}" role="button" class="secondary">Cancelar</a>
            </div>
        </form>
    </article>
@endsection