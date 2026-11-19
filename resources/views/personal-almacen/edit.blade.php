@extends('layouts.app')

@section('title', 'Editar Personal de Almacén')

@section('content')
    <h2>Editar Personal: {{ $personalAlmacen->nombres }} {{ $personalAlmacen->apellidos }}</h2>

    <article>
        <form method="POST" action="{{ route('personal-almacen.update', $personalAlmacen) }}">
            @csrf
            @method('PUT')

            <div class="grid">
                <label>
                    Código de Empleado *
                    <input type="text" name="codigo_empleado" value="{{ old('codigo_empleado', $personalAlmacen->codigo_empleado) }}" required maxlength="20">
                </label>

                <label>
                    DNI (8 dígitos) *
                    <input type="text" name="dni" value="{{ old('dni', $personalAlmacen->dni) }}" required minlength="8" maxlength="8" pattern="[0-9]{8}">
                </label>

                <label>
                    Turno *
                    <select name="turno" required>
                        @foreach(['Mañana (06:00 - 14:00)', 'Tarde (14:00 - 22:00)', 'Completo (08:00 - 17:00)'] as $turno)
                            <option value="{{ $turno }}" @selected(old('turno', $personalAlmacen->turno) === $turno)>{{ $turno }}</option>
                        @endforeach
                        @if(!in_array(old('turno', $personalAlmacen->turno), ['Mañana (06:00 - 14:00)', 'Tarde (14:00 - 22:00)', 'Completo (08:00 - 17:00)']))
                            <option value="{{ $personalAlmacen->turno }}" selected>{{ $personalAlmacen->turno }}</option>
                        @endif
                    </select>
                </label>
            </div>

            <div class="grid">
                <label>
                    Nombres *
                    <input type="text" name="nombres" value="{{ old('nombres', $personalAlmacen->nombres) }}" required maxlength="100">
                </label>

                <label>
                    Apellidos *
                    <input type="text" name="apellidos" value="{{ old('apellidos', $personalAlmacen->apellidos) }}" required maxlength="100">
                </label>
            </div>

            <div class="grid">
                <label>
                    Cuenta de Usuario Vinculada (Rol Almacén - Opcional)
                    <select name="user_id">
                        <option value="">-- Sin cuenta vinculada --</option>
                        @foreach($usuariosDisponibles as $usuario)
                            <option value="{{ $usuario->id }}" @selected(old('user_id', $personalAlmacen->user_id) == $usuario->id)>
                                {{ $usuario->name }} ({{ $usuario->email }})
                            </option>
                        @endforeach
                    </select>
                </label>

                <label style="display: flex; align-items: center; gap: 0.5rem; margin-top: 1.8rem;">
                    <input type="checkbox" name="activo" value="1" @checked(old('activo', $personalAlmacen->activo))>
                    Personal activo (habilitado para atender alquileres)
                </label>
            </div>

            <div class="acciones">
                <button type="submit">Actualizar Personal</button>
                <a href="{{ route('personal-almacen.index') }}" role="button" class="secondary">Cancelar</a>
            </div>
        </form>
    </article>
@endsection