@extends('layouts.app')

@section('titulo', 'Alquiler #' . $alquiler->id)

@section('contenido')
    <hgroup>
        <h1>Alquiler #{{ $alquiler->id }}</h1>
        <p>{{ $alquiler->fecha_salida->format('d/m/Y H:i') }} ·
           <x-estado-alquiler :estado="$alquiler->estado" /></p>
    </hgroup>

    <article>
        <p><strong>Cliente:</strong>
            <a href="{{ route('clientes.show', $alquiler->cliente) }}">
                {{ $alquiler->cliente->apellidos }}, {{ $alquiler->cliente->nombres }}
            </a>
            (Doc. {{ $alquiler->cliente->documento }})</p>
        <p><strong>Encargado de almacén:</strong>
            {{ $alquiler->personalAlmacen->apellidos }}, {{ $alquiler->personalAlmacen->nombres }}
            · {{ $alquiler->personalAlmacen->turno }} ({{ $alquiler->personalAlmacen->codigo_empleado }})</p>
        <p><strong>Salida:</strong> {{ $alquiler->fecha_salida->format('d/m/Y H:i') }}</p>
        <p><strong>Retorno programado:</strong> {{ $alquiler->fecha_retorno->format('d/m/Y H:i') }}</p>
        <p><strong>Equipo alquilado:</strong> {{ $alquiler->equipo_detalle }}</p>
    </article>

    <div class="acciones">
        @can('update', $alquiler)
            <a href="{{ route('alquileres.edit', $alquiler) }}" role="button">Editar</a>
        @endcan

        @can('cambiarEstado', $alquiler)
            @foreach ($alquiler->transicionesPermitidas() as $destino)
                <form method="POST" action="{{ route('alquileres.estado', $alquiler) }}"
                      @if ($destino === 'cancelado')
                          onsubmit="return confirm('¿Seguro que deseas cancelar este alquiler?')"
                      @endif>
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="{{ $destino }}">
                    <button type="submit"
                            class="{{ $destino === 'cancelado' ? 'secondary' : '' }}">
                        {{ \App\Models\Alquiler::ACCIONES[$destino] }}
                    </button>
                </form>
            @endforeach
        @endcan

        <a href="{{ route('alquileres.index') }}">Volver</a>
    </div>

    <h2>Devolución</h2>
    @if ($alquiler->devolucion)
        <article>
            <p><strong>Devuelto el:</strong> {{ $alquiler->devolucion->fecha_devolucion->format('d/m/Y H:i') }}</p>
            <p><strong>Estado del equipo:</strong> {{ ucfirst($alquiler->devolucion->estado_equipo) }}</p>
            <p><strong>Observaciones:</strong> {{ $alquiler->devolucion->observaciones ?: '—' }}</p>
            <a href="{{ route('devoluciones.show', $alquiler->devolucion) }}">Ver devolución</a>
        </article>
    @elseif ($alquiler->estado === 'confirmado')
        <p>Pendiente de devolución.
            <a href="{{ route('devoluciones.create', ['alquiler' => $alquiler->id]) }}">
                Registrar devolución
            </a>
        </p>
    @else
        <p>No aplica en estado <em>{{ $alquiler->estado }}</em>.</p>
    @endif
@endsection