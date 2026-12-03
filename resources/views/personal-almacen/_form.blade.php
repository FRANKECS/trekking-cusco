<div class="grid">
    <label>DNI (8 dígitos)
        <input name="dni" maxlength="8" inputmode="numeric"
               value="{{ old('dni', $trabajador->dni) }}"
               @error('dni') aria-invalid="true" @enderror>
        @error('dni') <small>{{ $message }}</small> @enderror
    </label>
    <label>Código de empleado
        <input name="codigo_empleado" maxlength="20" placeholder="ALM-001"
               value="{{ old('codigo_empleado', $trabajador->codigo_empleado) }}"
               @error('codigo_empleado') aria-invalid="true" @enderror>
        @error('codigo_empleado') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Nombres
        <input name="nombres" maxlength="100"
               value="{{ old('nombres', $trabajador->nombres) }}"
               @error('nombres') aria-invalid="true" @enderror>
        @error('nombres') <small>{{ $message }}</small> @enderror
    </label>
    <label>Apellidos
        <input name="apellidos" maxlength="100"
               value="{{ old('apellidos', $trabajador->apellidos) }}"
               @error('apellidos') aria-invalid="true" @enderror>
        @error('apellidos') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Turno de trabajo
        <select name="turno" @error('turno') aria-invalid="true" @enderror>
            <option value="">— Seleccione un turno —</option>
            @foreach ($turnos as $opcion)
                <option value="{{ $opcion }}" @selected(old('turno', $trabajador->turno) === $opcion)>
                    {{ $opcion }}
                </option>
            @endforeach
        </select>
        @error('turno') <small>{{ $message }}</small> @enderror
    </label>
    <label>Cuenta de acceso al sistema (opcional)
        <select name="user_id" @error('user_id') aria-invalid="true" @enderror>
            <option value="">Sin cuenta vinculada</option>
            @foreach ($usuarios as $usuario)
                <option value="{{ $usuario->id }}" @selected(old('user_id', $trabajador->user_id) == $usuario->id)>
                    {{ $usuario->name }} ({{ $usuario->email }})
                </option>
            @endforeach
        </select>
        @error('user_id') <small>{{ $message }}</small> @enderror
    </label>
</div>