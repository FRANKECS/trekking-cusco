@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    @php
        $user = auth()->user();
        $hoy = today();
    @endphp

    <hgroup>
        <h1>Hola, {{ $user->name }}</h1>
        <p>Rol: <strong>{{ $user->nombreRol() }}</strong> · {{ $hoy->format('d/m/Y') }}</p>
    </hgroup>

    @if ($user->tieneRol('almacen'))
        @php
            $misHoy = \App\Models\Alquiler::visiblesPara($user)
                ->delDia($hoy)
                ->with('cliente')
                ->orderBy('fecha_salida')
                ->get();
        @endphp

        <div class="acciones">
            <a href="{{ route('agenda') }}" role="button">Ver mi agenda de hoy</a>
            <a href="{{ route('alquileres.index') }}" role="button" class="outline">Mis alquileres</a>
            <a href="{{ route('devoluciones.index') }}" role="button" class="outline">Devoluciones</a>
        </div>

        <h2>Mis entregas de hoy ({{ $misHoy->count() }})</h2>
        @if ($misHoy->isEmpty())
            <p>No tienes entregas programadas para hoy.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Hora</th>
                        <th>Cliente</th>
                        <th>Equipo</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($misHoy as $alquiler)
                    <tr>
                        <td><strong>{{ $alquiler->fecha_salida->format('H:i') }}</strong></td>
                        <td>{{ $alquiler->cliente->apellidos }}, {{ $alquiler->cliente->nombres }}</td>
                        <td>{{ $alquiler->equipo_detalle }}</td>
                        <td><x-estado-alquiler :estado="$alquiler->estado" /></td>
                        <td><a href="{{ route('alquileres.show', $alquiler) }}">Ver</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    @else
        <div class="acciones">
            <a href="{{ route('alquileres.create') }}" role="button">+ Programar alquiler</a>
            <a href="{{ route('agenda') }}" role="button" class="outline">Agenda del día</a>
            <a href="{{ route('alquileres.index', ['fecha' => $hoy->toDateString()]) }}" role="button" class="outline">Alquileres de hoy</a>
        </div>

        <div class="grid">
            <article>
                <header><strong>🧳 Clientes Turistas</strong></header>
                <p>Registro de visitantes nacionales y extranjeros mayores de edad, documentos e historial.</p>
                <footer><a href="{{ route('clientes.index') }}" role="button" class="outline">Ir a Clientes</a></footer>
            </article>

            @if ($user->tieneRol('administrador'))
                <article>
                    <header><strong>👷 Personal de Almacén</strong></header>
                    <p>Control de turnos, códigos de empleado, vinculación de cuentas y estado operativo.</p>
                    <footer><a href="{{ route('personal-almacen.index') }}" role="button" class="outline">Ir a Personal</a></footer>
                </article>
            @endif

            <article>
                <header><strong>🧾 Alquileres de Equipos</strong></header>
                <p>Programación de entregas por bloques de 30 minutos, confirmación y cancelación.</p>
                <footer><a href="{{ route('alquileres.index') }}" role="button" class="outline">Ir a Alquileres</a></footer>
            </article>

            <article>
                <header><strong>🔧 Devoluciones</strong></header>
                <p>Recepción de equipos al retorno de ruta y revisión de estado técnico.</p>
                <footer><a href="{{ route('devoluciones.index') }}" role="button" class="outline">Ir a Devoluciones</a></footer>
            </article>
        </div>
    @endif
@endsection