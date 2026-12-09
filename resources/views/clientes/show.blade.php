@extends('layouts.app')

@section('titulo', 'Ficha del cliente')

@section('contenido')
    <hgroup>
        <h1>{{ $cliente->apellidos }}, {{ $cliente->nombres }}</h1>
        <p>Doc. {{ $cliente->documento }} · {{ $cliente->nacionalidad }} · {{ $cliente->fecha_nacimiento->age }} años</p>
    </hgroup>

    <article>
        <p><strong>Fecha de nacimiento:</strong> {{ $cliente->fecha_nacimiento->format('d/m/Y') }}</p>
        <p><strong>Teléfono / WhatsApp:</strong> {{ $cliente->telefono ?? '—' }}</p>
        <p><strong>Correo electrónico:</strong> {{ $cliente->correo ?? '—' }}</p>
    </article>

    <h2>Últimos alquileres</h2>
    @forelse ($alquileres as $alquiler)
        <p>
            Salida: {{ $alquiler->fecha_salida->format('d/m/Y H:i') }} ·
            Equipo: {{ $alquiler->equipo_detalle }} ·
            <x-estado-alquiler :estado="$alquiler->estado" /> ·
            Atendido por: {{ $alquiler->personalAlmacen->apellidos }}
        </p>
    @empty
        <p>Este cliente no tiene alquileres registrados.</p>
    @endforelse

    <div class="acciones">
        @if (auth()->user()->tieneRol('administrador', 'atencion'))
            <a href="{{ route('alquileres.create', ['cliente' => $cliente->id]) }}"
               role="button">Programar alquiler</a>
            <a href="{{ route('clientes.edit', $cliente) }}" role="button">Editar</a>
        @endif

        <a href="{{ route('clientes.index') }}">Volver al listado</a>

        @if (auth()->user()->tieneRol('administrador'))
            <form method="POST" action="{{ route('clientes.destroy', $cliente) }}"
                  onsubmit="return confirm('¿Eliminar a este cliente?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="secondary">Eliminar</button>
            </form>
        @endif
    </div>
@endsection