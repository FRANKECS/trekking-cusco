@extends('layouts.app')

@section('titulo', 'Personal de almacén')

@section('contenido')
    <hgroup>
        <h1>Personal de almacén</h1>
        <p>{{ $personal->total() }} trabajadores encontrados</p>
    </hgroup>

    <form method="GET" action="{{ route('personal-almacen.index') }}" class="grid">
        <input type="search" name="buscar" value="{{ $buscar }}"
               placeholder="Buscar por DNI, código o apellidos">

        <select name="turno">
            <option value="">Todos los turnos</option>
            @foreach ($turnos as $opcion)
                <option value="{{ $opcion }}" @selected($turno === $opcion)>{{ $opcion }}</option>
            @endforeach
        </select>

        <select name="estado">
            <option value="activos" @selected($estado === 'activos')>Solo activos</option>
            <option value="inactivos" @selected($estado === 'inactivos')>Solo inactivos</option>
            <option value="todos" @selected($estado === 'todos')>Todos</option>
        </select>

        <button type="submit">Filtrar</button>
    </form>

    <p>
        <a href="{{ route('personal-almacen.create') }}" role="button">+ Registrar trabajador</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>DNI</th>
                <th>Apellidos y nombres</th>
                <th>Turno</th>
                <th>Cuenta</th>
                <th>Alquileres</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($personal as $trabajador)
                <tr>
                    <td>{{ $trabajador->codigo_empleado }}</td>
                    <td>{{ $trabajador->dni }}</td>
                    <td>{{ $trabajador->apellidos }}, {{ $trabajador->nombres }}</td>
                    <td>{{ $trabajador->turno }}</td>
                    <td>{{ $trabajador->user?->email ?? 'Sin cuenta' }}</td>
                    <td>{{ $trabajador->alquileres_count }}</td>
                    <td><x-estado :activo="$trabajador->activo" /></td>
                    <td>
                        <a href="{{ route('personal-almacen.show', $trabajador) }}">Ver</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No se encontró personal con esos filtros.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $personal->links('pagination::simple-default') }}
@endsection