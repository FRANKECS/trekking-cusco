@extends('layouts.app')

@section('title', 'Personal de Almacén')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2 style="margin: 0;">👷 Personal de Almacén</h2>
        <a href="{{ route('personal-almacen.create') }}" role="button">+ Nuevo Personal</a>
    </div>

    <form method="GET" action="{{ route('personal-almacen.index') }}" role="search">
        <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar por DNI, código de empleado, nombres o apellidos...">
        <button type="submit">Buscar</button>
        @if($buscar !== '')
            <a href="{{ route('personal-almacen.index') }}" role="button" class="secondary">Limpiar</a>
        @endif
    </form>

    <figure>
        <table class="striped">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>DNI</th>
                    <th>Trabajador</th>
                    <th>Turno</th>
                    <th>Usuario Sistema</th>
                    <th>Estado</th>
                    <th>Atenciones</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($personal as $trabajador)
                    <tr>
                        <td><strong>{{ $trabajador->codigo_empleado }}</strong></td>
                        <td>{{ $trabajador->dni }}</td>
                        <td>{{ $trabajador->apellidos }}, {{ $trabajador->nombres }}</td>
                        <td>{{ $trabajador->turno }}</td>
                        <td>
                            @if($trabajador->user)
                                <small>{{ $trabajador->user->name }}<br>({{ $trabajador->user->email }})</small>
                            @else
                                <small style="color: #777;">Sin cuenta vinculada</small>
                            @endif
                        </td>
                        <td>
                            @if($trabajador->activo)
                                <span class="badge badge-success">Activo</span>
                            @else
                                <span class="badge badge-danger">Inactivo</span>
                            @endif
                        </td>
                        <td><span class="badge badge-info">{{ $trabajador->alquileres_count }}</span></td>
                        <td>
                            <div class="acciones">
                                <a href="{{ route('personal-almacen.show', $trabajador) }}" role="button" class="outline btn-sm">Ver</a>
                                <a href="{{ route('personal-almacen.edit', $trabajador) }}" role="button" class="secondary btn-sm">Editar</a>
                                <form method="POST" action="{{ route('personal-almacen.destroy', $trabajador) }}" onsubmit="return confirm('¿Eliminar este registro de personal?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="contrast btn-sm">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center;">No se encontró personal de almacén registrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>

    {{ $personal->links() }}
@endsection