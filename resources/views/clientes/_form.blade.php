<div class="grid">
    <label>Documento (DNI o Pasaporte)
        <input name="documento" maxlength="20"
               value="{{ old('documento', $cliente->documento) }}"
               @error('documento') aria-invalid="true" @enderror>
        @error('documento') <small>{{ $message }}</small> @enderror
    </label>
    <label>Nacionalidad
        <input name="nacionalidad" maxlength="60"
               value="{{ old('nacionalidad', $cliente->nacionalidad) }}"
               @error('nacionalidad') aria-invalid="true" @enderror>
        @error('nacionalidad') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Nombres
        <input name="nombres" maxlength="100"
               value="{{ old('nombres', $cliente->nombres) }}"
               @error('nombres') aria-invalid="true" @enderror>
        @error('nombres') <small>{{ $message }}</small> @enderror
    </label>
    <label>Apellidos
        <input name="apellidos" maxlength="100"
               value="{{ old('apellidos', $cliente->apellidos) }}"
               @error('apellidos') aria-invalid="true" @enderror>
        @error('apellidos') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Fecha de nacimiento
        <input type="date" name="fecha_nacimiento"
               value="{{ old('fecha_nacimiento', $cliente->fecha_nacimiento?->format('Y-m-d')) }}"
               @error('fecha_nacimiento') aria-invalid="true" @enderror>
        @error('fecha_nacimiento') <small>{{ $message }}</small> @enderror
    </label>
    <label>Teléfono / WhatsApp
        <input name="telefono" maxlength="25"
               value="{{ old('telefono', $cliente->telefono) }}"
               @error('telefono') aria-invalid="true" @enderror>
        @error('telefono') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>Correo electrónico
    <input type="email" name="correo" maxlength="120"
           value="{{ old('correo', $cliente->correo) }}"
           @error('correo') aria-invalid="true" @enderror>
    @error('correo') <small>{{ $message }}</small> @enderror
</label>