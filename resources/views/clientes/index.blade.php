@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2 style="margin: 0;">🧳 Clientes Turistas</h2>
        <a href="{{ route('clientes.create') }}" role="button">+ Nuevo Cliente</a>
    </div>

    <form method="GET" action="{{ route('clientes.index') }}" role="search">
        <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar por documento, nombres o apellidos...">
        <button type="submit">Buscar</button>
        @if($buscar !== '')
            <a href="{{ route('clientes.index') }}" role="button" class="secondary">Limpiar</a>
        @endif
    </form>

    <figure>
        <table class="striped">
            <thead>
                <tr>
                    <th>Documento</th>
                    <th>Cliente</th>
                    <th>Nacionalidad</th>
                    <th>Contacto</th>
                    <th>Alquileres</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clientes as $cliente)
                    <tr>
                        <td><strong>{{ $cliente->documento }}</strong></td>
                        <td>{{ $cliente->apellidos }}, {{ $cliente->nombres }}</td>
                        <td>{{ $cliente->nacionalidad }}</td>
                        <td>
                            <small>
                                {{ $cliente->telefono ?? 'Sin teléfono' }}<br>
                                {{ $cliente->correo ?? '' }}
                            </small>
                        </td>
                        <td><span class="badge badge-info">{{ $cliente->alquileres_count }}</span></td>
                        <td>
                            <div class="acciones">
                                <a href="{{ route('clientes.show', $cliente) }}" role="button" class="outline btn-sm">Ver</a>
                                <a href="{{ route('clientes.edit', $cliente) }}" role="button" class="secondary btn-sm">Editar</a>
                                <form method="POST" action="{{ route('clientes.destroy', $cliente) }}" onsubmit="return confirm('¿Eliminar este cliente?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="contrast btn-sm">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">No se encontraron clientes registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>

    {{ $clientes->links() }}
@endsection