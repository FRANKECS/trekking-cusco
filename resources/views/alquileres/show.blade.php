@extends('layouts.app')

@section('title', 'Detalle de Alquiler')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2 style="margin: 0;">Detalle del Alquiler #{{ $alquiler->id }}</h2>
        <div class="acciones">
            @if($alquiler->estado === 'entregado' && !$alquiler->devolucion)
                <a href="{{ route('devoluciones.create', ['alquiler_id' => $alquiler->id]) }}" role="button">Registrar Devolución</a>
            @endif
            @if(!$alquiler->devolucion)
                <a href="{{ route('alquileres.edit', $alquiler) }}" role="button" class="secondary">Editar</a>
            @endif
            <a href="{{ route('alquileres.index') }}" role="button" class="outline">Volver</a>
        </div>
    </div>

    <article>
        <div class="grid">
            <div>
                <p><strong>Cliente:</strong> <a href="{{ route('clientes.show', $alquiler->cliente) }}">{{ $alquiler->cliente?->nombres }} {{ $alquiler->cliente?->apellidos }}</a> ({{ $alquiler->cliente?->documento }})</p>
                <p><strong>Atendido por:</strong> <a href="{{ route('personal-almacen.show', $alquiler->personalAlmacen) }}">{{ $alquiler->personalAlmacen?->nombres }} {{ $alquiler->personalAlmacen?->apellidos }}</a></p>
                <p><strong>Estado:</strong> <span class="badge badge-info">{{ ucfirst($alquiler->estado) }}</span></p>
            </div>
            <div>
                <p><strong>Fecha de Salida:</strong> {{ $alquiler->fecha_salida?->format('d/m/Y H:i') }}</p>
                <p><strong>Fecha de Retorno:</strong> {{ $alquiler->fecha_retorno?->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        <hr>
        <p><strong>Detalle de Equipos:</strong><br>{{ $alquiler->equipo_detalle }}</p>
    </article>

    @if($alquiler->devolucion)
        <h3>Devolución Registrada</h3>
        <article>
            <p><strong>Estado del Equipo al Retorno:</strong> {{ $alquiler->devolucion->estado_equipo }}</p>
            <p><strong>Observaciones / Daños:</strong> {{ $alquiler->devolucion->observaciones_danos ?? 'Sin observaciones' }}</p>
            <p><strong>Penalidad Aplicada:</strong> S/ {{ number_format((float) $alquiler->devolucion->penalidad, 2) }}</p>
            <a href="{{ route('devoluciones.show', $alquiler->devolucion) }}" role="button" class="outline btn-sm">Ver Ficha de Devolución</a>
        </article>
    @endif
@endsection