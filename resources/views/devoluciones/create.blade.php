@extends('layouts.app')

@section('title', 'Registrar Devolución')

@section('content')
    <h2>Registrar Devolución de Equipos</h2>

    <article>
        @if($alquileresPendientes->isEmpty())
            <p>No hay alquileres en estado <strong>entregado</strong> pendientes de devolución en este momento.</p>
            <a href="{{ route('alquileres.index') }}" role="button" class="outline">Ir a Alquileres</a>
        @else
            <form method="POST" action="{{ route('devoluciones.store') }}">
                @csrf

                <label>
                    Alquiler Entregado Pendiente de Retorno *
                    <select name="alquiler_id" required>
                        <option value="">-- Seleccionar alquiler --</option>
                        @foreach($alquileresPendientes as $alquiler)
                            <option value="{{ $alquiler->id }}" @selected(old('alquiler_id', $alquilerSeleccionadoId) == $alquiler->id)>
                                #{{ $alquiler->id }} · {{ $alquiler->cliente?->apellidos }}, {{ $alquiler->cliente?->nombres }} ({{ $alquiler->cliente?->documento }}) — {{ \Illuminate\Support\Str::limit($alquiler->equipo_detalle, 45) }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <div class="grid">
                    <label>
                        Estado del Equipo al Retorno *
                        <select name="estado_equipo" required>
                            @foreach(['Óptimo / Sin daños', 'Desgaste normal de ruta', 'Sucio / Requiere limpieza profunda', 'Daño leve reparable', 'Daño grave / Pieza faltante'] as $estado)
                                <option value="{{ $estado }}" @selected(old('estado_equipo') === $estado)>{{ $estado }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        Penalidad / Cargo Adicional (S/) *
                        <input type="number" name="penalidad" value="{{ old('penalidad', '0.00') }}" step="0.01" min="0" max="99999.99" required>
                    </label>
                </div>

                <label>
                    Observaciones / Detalle de Daños
                    <textarea name="observaciones_danos" rows="3" placeholder="Ej. Cierre lateral de carpa atascado, bastón izquierdo con punta desgastada..." maxlength="1000">{{ old('observaciones_danos') }}</textarea>
                </label>

                <div class="acciones">
                    <button type="submit">Confirmar Devolución</button>
                    <a href="{{ route('devoluciones.index') }}" role="button" class="secondary">Cancelar</a>
                </div>
            </form>
        @endif
    </article>
@endsection