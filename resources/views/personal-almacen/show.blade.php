@extends('layouts.app')

@section('titulo', 'Ficha del trabajador')

@section('contenido')
    <hgroup>
        <h1>{{ $trabajador->apellidos }}, {{ $trabajador->nombres }}</h1>
        <p>Código {{ $trabajador->codigo_empleado }} · DNI {{ $trabajador->dni }} · <x-estado :activo="$trabajador->activo" /></p>
    </hgroup>

    <article>
        <p><strong>Turno de trabajo:</strong> {{ $trabajador->turno }}</p>
        <p><strong>Cuenta de acceso:</strong>
            @if ($trabajador->user)
                {{ $trabajador->user->name }} ({{ $trabajador->user->email }})
            @else
                Sin cuenta vinculada
            @endif
        </p>
    </article>

    <h2>Últimos alquileres atendidos</h2>
    @forelse ($alquileres as $alquiler)
        <p>
            <strong>{{ $alquiler->codigo_contrato }}</strong> ·
            Salida: {{ $alquiler->fecha_salida->format('d/m/Y H:i') }} ·
            Cliente: {{ $alquiler->cliente->apellidos }}, {{ $alquiler->cliente->nombres }} ·
            Estado: {{ ucfirst($alquiler->estado) }}
        </p>
    @empty
        <p>Este trabajador aún no ha atendido alquileres.</p>
    @endforelse

    <div class="acciones">
        <a href="{{ route('personal-almacen.edit', $trabajador) }}" role="button">Editar</a>
        <form method="POST" action="{{ route('personal-almacen.cambiar-estado', $trabajador) }}"
              onsubmit="return confirm('¿Confirmar el cambio de estado de este trabajador?')">
            @csrf
            @method('PATCH')
            <button type="submit" class="secondary">
                {{ $trabajador->activo ? 'Desactivar trabajador' : 'Reactivar trabajador' }}
            </button>
        </form>
        <a href="{{ route('personal-almacen.index') }}">Volver al listado</a>
    </div>
@endsection