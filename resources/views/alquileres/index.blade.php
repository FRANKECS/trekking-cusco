@extends('layouts.app')

@section('title', 'Alquileres')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2 style="margin: 0;">🧾 Alquileres de Equipos</h2>
        <a href="{{ route('alquileres.create') }}" role="button">+ Nuevo Alquiler</a>
    </div>

    <form method="GET" action="{{ route('alquileres.index') }}" class="grid">
        <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar por cliente, documento o equipo...">
        <select name="estado">
            <option value="">-- Todos los estados --</option>
            @foreach(['reservado' => 'Reservado', 'entregado' => 'Entregado', 'devuelto' => 'Devuelto', 'cancelado' => 'Cancelado'] as $valor => $etiqueta)
                <option value="{{ $valor }}" @selected($estado === $valor)>{{ $etiqueta }}</option>
            @endforeach
        </select>
        <div class="acciones">
            <button type="submit">Filtrar</button>
            @if($buscar !== '' || $estado !== '')
                <a href="{{ route('alquileres.index') }}" role="button" class="secondary">Limpiar</a>
            @endif
        </div>
    </form>

    <figure>
        <table class="striped">
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Equipos</th>
                    <th>Salida / Retorno</th>
                    <th>Atendido por</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alquileres as $alquiler)
                    <tr>
                        <td>
                            <strong>{{ $alquiler->cliente?->apellidos }}, {{ $alquiler->cliente?->nombres }}</strong><br>
                            <small>{{ $alquiler->cliente?->documento }}</small>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($alquiler->equipo_detalle, 55) }}</td>
                        <td>
                            <small>
                                <strong>Sal:</strong> {{ $alquiler->fecha_salida?->format('d/m/Y H:i') }}<br>
                                <strong>Ret:</strong> {{ $alquiler->fecha_retorno?->format('d/m/Y H:i') }}
                            </small>
                        </td>
                        <td><small>{{ $alquiler->personalAlmacen?->nombres }} {{ $alquiler->personalAlmacen?->apellidos }}</small></td>
                        <td>
                            @php
                                $claseBadge = match($alquiler->estado) {
                                    'reservado' => 'badge-warning',
                                    'entregado' => 'badge-info',
                                    'devuelto'  => 'badge-success',
                                    default     => 'badge-danger',
                                };
                            @endphp
                            <span class="badge {{ $claseBadge }}">{{ ucfirst($alquiler->estado) }}</span>
                        </td>
                        <td>
                            <div class="acciones">
                                <a href="{{ route('alquileres.show', $alquiler) }}" role="button" class="outline btn-sm">Ver</a>
                                @if($alquiler->estado === 'entregado' && !$alquiler->devolucion)
                                    <a href="{{ route('devoluciones.create', ['alquiler_id' => $alquiler->id]) }}" role="button" class="btn-sm">Devolver</a>
                                @endif
                                @if(!$alquiler->devolucion)
                                    <a href="{{ route('alquileres.edit', $alquiler) }}" role="button" class="secondary btn-sm">Editar</a>
                                    <form method="POST" action="{{ route('alquileres.destroy', $alquiler) }}" onsubmit="return confirm('¿Eliminar este alquiler?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="contrast btn-sm">Eliminar</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">No se encontraron alquileres registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>

    {{ $alquileres->links() }}
@endsection