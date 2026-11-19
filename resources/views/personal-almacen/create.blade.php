@extends('layouts.app')

@section('title', 'Registrar Personal de Almacén')

@section('content')
    <h2>Registrar Personal de Almacén</h2>

    <article>
        <form method="POST" action="{{ route('personal-almacen.store') }}">
            @csrf

            <div class="grid">
                <label>
                    Código de Empleado *
                    <input type="text" name="codigo_empleado" value="{{ old('codigo_empleado') }}" placeholder="Ej. ALM-005" required maxlength="20">
                </label>

                <label>
                    DNI (8 dígitos) *
                    <input type="text" name="dni" value="{{ old('dni') }}" required minlength="8" maxlength="8" pattern="[0-9]{8}">
                </label>

                <label>
                    Turno *
                    <select name="turno" required>
                        <option value="">-- Seleccionar turno --</option>
                        @foreach(['Mañana (06:00 - 14:00)', 'Tarde (14:00 - 22:00)', 'Completo (08:00 - 17:00)'] as $turno)
                            <option value="{{ $turno }}" @selected(old('turno') === $turno)>{{ $turno }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="grid">
                <label>
                    Nombres *
                    <input type="text" name="nombres" value="{{ old('nombres') }}" required maxlength="100">
                </label>

                <label>
                    Apellidos *
                    <input type="text" name="apellidos" value="{{ old('apellidos') }}" required maxlength="100">
                </label>
            </div>

            <div class="grid">
                <label>
                    Cuenta de Usuario Vinculada (Rol Almacén - Opcional)
                    <select name="user_id">
                        <option value="">-- Sin cuenta vinculada --</option>
                        @foreach($usuariosDisponibles as $usuario)
                            <option value="{{ $usuario->id }}" @selected(old('user_id') == $usuario->id)>
                                {{ $usuario->name }} ({{ $usuario->email }})
                            </option>
                        @endforeach
                    </select>
                </label>

                <label style="display: flex; align-items: center; gap: 0.5rem; margin-top: 1.8rem;">
                    <input type="checkbox" name="activo" value="1" @checked(old('activo', true))>
                    Personal activo (habilitado para atender alquileres)
                </label>
            </div>

            <div class="acciones">
                <button type="submit">Guardar Personal</button>
                <a href="{{ route('personal-almacen.index') }}" role="button" class="secondary">Cancelar</a>
            </div>
        </form>
    </article>
@endsection