@extends('layouts.app')

@section('title', 'Detalle de Devolución')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2 style="margin: 0;">Ficha de Devolución #{{ $devolucion->id }}</h2>
        <div class="acciones">
            <a href="{{ route('devoluciones.edit', $devolucion) }}" role="button" class="secondary">Editar</a>
            <a href="{{ route('devoluciones.index') }}" role="button" class="outline">Volver</a>
        </div>
    </div>

    <article>
        <div class="grid">
            <div>
                <p><strong>Alquiler:</strong> <a href="{{ route('alquileres.show', $devolucion->alquiler) }}">#{{ $devolucion->alquiler_id }}</a></p>
                <p><strong>Cliente:</strong> {{ $devolucion->alquiler?->cliente?->nombres }} {{ $devolucion->alquiler?->cliente?->apellidos }}</p>
                <p><strong>Recibido en Almacén por:</strong> {{ $devolucion->alquiler?->personalAlmacen?->nombres }} {{ $devolucion->alquiler?->personalAlmacen?->apellidos }}</p>
            </div>
            <div>
                <p><strong>Fecha de Recepción:</strong> {{ $devolucion->created_at?->format('d/m/Y H:i') }}</p>
                <p><strong>Estado del Equipo:</strong> <span class="badge badge-info">{{ $devolucion->estado_equipo }}</span></p>
                <p><strong>Penalidad Aplicada:</strong> <strong>S/ {{ number_format((float) $devolucion->penalidad, 2) }}</strong></p>
            </div>
        </div>
        <hr>
        <p><strong>Equipos del Alquiler:</strong><br>{{ $devolucion->alquiler?->equipo_detalle }}</p>
        <p><strong>Observaciones y Daños Reportados:</strong><br>{{ $devolucion->observaciones_danos ?? 'Sin observaciones registradas.' }}</p>
    </article>
@endsection