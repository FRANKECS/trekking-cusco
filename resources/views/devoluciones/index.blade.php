@extends('layouts.app')

@section('title', 'Devoluciones')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2 style="margin: 0;">🔧 Devoluciones de Equipos</h2>
        <a href="{{ route('devoluciones.create') }}" role="button">+ Registrar Devolución</a>
    </div>

    <form method="GET" action="{{ route('devoluciones.index') }}" role="search">
        <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar por cliente, equipo o estado de recepción...">
        <button type="submit">Buscar</button>
        @if($buscar !== '')
            <a href="{{ route('devoluciones.index') }}" role="button" class="secondary">Limpiar</a>
        @endif
    </form>

    <figure>
        <table class="striped">
            <thead>
                <tr>
                    <th>Fecha Registro</th>
                    <th>Cliente</th>
                    <th>Equipos Devueltos</th>
                    <th>Estado del Equipo</th>
                    <th>Penalidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($devoluciones as $devolucion)
                    <tr>
                        <td><small>{{ $devolucion->created_at?->format('d/m/Y H:i') }}</small></td>
                        <td>
                            <strong>{{ $devolucion->alquiler?->cliente?->apellidos }}, {{ $devolucion->alquiler?->cliente?->nombres }}</strong><br>
                            <small>{{ $devolucion->alquiler?->cliente?->documento }}</small>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($devolucion->alquiler?->equipo_detalle, 50) }}</td>
                        <td><span class="badge badge-info">{{ $devolucion->estado_equipo }}</span></td>
                        <td>
                            @if((float) $devolucion->penalidad > 0)
                                <span class="badge badge-danger">S/ {{ number_format((float) $devolucion->penalidad, 2) }}</span>
                            @else
                                <span class="badge badge-success">S/ 0.00</span>
                            @endif
                        </td>
                        <td>
                            <div class="acciones">
                                <a href="{{ route('devoluciones.show', $devolucion) }}" role="button" class="outline btn-sm">Ver</a>
                                <a href="{{ route('devoluciones.edit', $devolucion) }}" role="button" class="secondary btn-sm">Editar</a>
                                <form method="POST" action="{{ route('devoluciones.destroy', $devolucion) }}" onsubmit="return confirm('¿Anular esta devolución? El alquiler volverá a estado entregado.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="contrast btn-sm">Anular</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">No se encontraron devoluciones registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>

    {{ $devoluciones->links() }}
@endsection