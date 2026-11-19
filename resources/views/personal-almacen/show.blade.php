@extends('layouts.app')

@section('title', 'Detalle de Personal')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2 style="margin: 0;">Detalle del Personal de Almacén</h2>
        <div class="acciones">
            <a href="{{ route('personal-almacen.edit', $personalAlmacen) }}" role="button" class="secondary">Editar</a>
            <a href="{{ route('personal-almacen.index') }}" role="button" class="outline">Volver</a>
        </div>
    </div>

    <article>
        <div class="grid">
            <div>
                <p><strong>Nombre Completo:</strong> {{ $personalAlmacen->nombres }} {{ $personalAlmacen->apellidos }}</p>
                <p><strong>Código de Empleado:</strong> {{ $personalAlmacen->codigo_empleado }}</p>
                <p><strong>DNI:</strong> {{ $personalAlmacen->dni }}</p>
            </div>
            <div>
                <p><strong>Turno:</strong> {{ $personalAlmacen->turno }}</p>
                <p><strong>Estado:</strong>
                    @if($personalAlmacen->activo)
                        <span class="badge badge-success">Activo</span>
                    @else
                        <span class="badge badge-danger">Inactivo</span>
                    @endif
                </p>
                <p><strong>Usuario Vinculado:</strong> {{ $personalAlmacen->user ? $personalAlmacen->user->name . ' (' . $personalAlmacen->user->email . ')' : 'Sin cuenta vinculada' }}</p>
            </div>
        </div>
    </article>

    <h3>Alquileres Atendidos ({{ $personalAlmacen->alquileres->count() }})</h3>
    <figure>
        <table class="striped">
            <thead>
                <tr>
                    <th>Salida</th>
                    <th>Retorno</th>
                    <th>Cliente</th>
                    <th>Equipos</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($personalAlmacen->alquileres as $alquiler)
                    <tr>
                        <td>{{ $alquiler->fecha_salida?->format('d/m/Y H:i') }}</td>
                        <td>{{ $alquiler->fecha_retorno?->format('d/m/Y H:i') }}</td>
                        <td>{{ $alquiler->cliente?->apellidos }}, {{ $alquiler->cliente?->nombres }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($alquiler->equipo_detalle, 50) }}</td>
                        <td><span class="badge badge-info">{{ ucfirst($alquiler->estado) }}</span></td>
                        <td><a href="{{ route('alquileres.show', $alquiler) }}" role="button" class="outline btn-sm">Ver</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">Este trabajador aún no ha atendido alquileres.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>
@endsection