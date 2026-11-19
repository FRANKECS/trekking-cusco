@extends('layouts.app')

@section('title', 'Detalle de Cliente')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2 style="margin: 0;">Detalle del Cliente</h2>
        <div class="acciones">
            <a href="{{ route('clientes.edit', $cliente) }}" role="button" class="secondary">Editar</a>
            <a href="{{ route('clientes.index') }}" role="button" class="outline">Volver</a>
        </div>
    </div>

    <article>
        <div class="grid">
            <div>
                <p><strong>Nombre Completo:</strong> {{ $cliente->nombres }} {{ $cliente->apellidos }}</p>
                <p><strong>Documento:</strong> {{ $cliente->documento }}</p>
                <p><strong>Nacionalidad:</strong> {{ $cliente->nacionalidad }}</p>
            </div>
            <div>
                <p><strong>Fecha de Nacimiento:</strong> {{ $cliente->fecha_nacimiento?->format('d/m/Y') }}</p>
                <p><strong>Teléfono:</strong> {{ $cliente->telefono ?? 'No registrado' }}</p>
                <p><strong>Correo:</strong> {{ $cliente->correo ?? 'No registrado' }}</p>
            </div>
        </div>
    </article>

    <h3>Historial de Alquileres ({{ $cliente->alquileres->count() }})</h3>
    <figure>
        <table class="striped">
            <thead>
                <tr>
                    <th>Salida</th>
                    <th>Retorno</th>
                    <th>Equipos</th>
                    <th>Atendido por</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cliente->alquileres as $alquiler)
                    <tr>
                        <td>{{ $alquiler->fecha_salida?->format('d/m/Y H:i') }}</td>
                        <td>{{ $alquiler->fecha_retorno?->format('d/m/Y H:i') }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($alquiler->equipo_detalle, 50) }}</td>
                        <td>{{ $alquiler->personalAlmacen?->nombres }} {{ $alquiler->personalAlmacen?->apellidos }}</td>
                        <td><span class="badge badge-info">{{ ucfirst($alquiler->estado) }}</span></td>
                        <td><a href="{{ route('alquileres.show', $alquiler) }}" role="button" class="outline btn-sm">Ver</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">Este cliente aún no tiene alquileres registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>
@endsection