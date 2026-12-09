@extends('layouts.app')

@section('titulo', 'Alquileres')

@section('contenido')
    <h1>Alquileres</h1>

    <form method="GET" action="{{ route('alquileres.index') }}" class="grid">
        <label>Fecha
            <input type="date" name="fecha" value="{{ request('fecha') }}">
        </label>
        @unless (auth()->user()->tieneRol('almacen'))
            <label>Encargado almacén
                <select name="encargado">
                    <option value="">Todos</option>
                    @foreach ($encargados as $e)
                        <option value="{{ $e->id }}"
                            @selected(request('encargado') == $e->id)>
                            {{ $e->apellidos }} · {{ $e->turno }}
                        </option>
                    @endforeach
                </select>
            </label>
        @endunless
        <label>Estado
            <select name="estado">
                <option value="">Todos</option>
                @foreach (\App\Models\Alquiler::ESTADOS as $est)
                    <option value="{{ $est }}" @selected(request('estado') === $est)>
                        {{ ucfirst($est) }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>Cliente
            <input type="search" name="buscar" placeholder="Apellidos o documento"
                   value="{{ request('buscar') }}">
        </label>
        <button type="submit">Filtrar</button>
    </form>

    <div class="acciones">
        <a href="{{ route('alquileres.index', ['fecha' => today()->toDateString()]) }}">Alquileres de hoy</a>
        <a href="{{ route('alquileres.index') }}">Quitar filtros</a>
        @if (auth()->user()->tieneRol('administrador', 'atencion'))
            <a href="{{ route('alquileres.create') }}" role="button">+ Programar alquiler</a>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Fecha y hora</th>
                <th>Cliente</th>
                <th>Encargado almacén</th>
                <th>Equipo</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($alquileres as $alquiler)
            <tr>
                <td>{{ $alquiler->fecha_salida->format('d/m/Y H:i') }}</td>
                <td>{{ $alquiler->cliente->apellidos }}, {{ $alquiler->cliente->nombres }}</td>
                <td>{{ $alquiler->personalAlmacen->apellidos }}
                    <small>{{ $alquiler->personalAlmacen->codigo_empleado }}</small></td>
                <td>{{ $alquiler->equipo_detalle }}</td>
                <td><x-estado-alquiler :estado="$alquiler->estado" /></td>
                <td><a href="{{ route('alquileres.show', $alquiler) }}">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="6">No hay alquileres con esos filtros.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $alquileres->links() }}
@endsection