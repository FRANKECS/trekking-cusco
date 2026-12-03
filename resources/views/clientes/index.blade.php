@extends('layouts.app')

@section('titulo', 'Clientes')

@section('contenido')
    <hgroup>
        <h1>Clientes</h1>
        <p>{{ $clientes->total() }} clientes encontrados</p>
    </hgroup>

    <form method="GET" action="{{ route('clientes.index') }}" role="search">
        <input type="search" name="buscar" value="{{ $buscar }}"
               placeholder="Buscar por documento, apellidos o nombres">
        <button type="submit">Buscar</button>
    </form>

    @if (auth()->user()->tieneRol('administrador', 'atencion'))
        <p>
            <a href="{{ route('clientes.create') }}" role="button">+ Registrar cliente</a>
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Documento</th>
                <th>Apellidos y nombres</th>
                <th>Nacionalidad</th>
                <th>Edad</th>
                <th>Teléfono</th>
                <th>Alquileres</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->documento }}</td>
                    <td>{{ $cliente->apellidos }}, {{ $cliente->nombres }}</td>
                    <td>{{ $cliente->nacionalidad }}</td>
                    <td>{{ $cliente->fecha_nacimiento->age }} años</td>
                    <td>{{ $cliente->telefono ?? '—' }}</td>
                    <td>{{ $cliente->alquileres_count }}</td>
                    <td>
                        <a href="{{ route('clientes.show', $cliente) }}">Ver</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No se encontraron clientes.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $clientes->links() }}
@endsection