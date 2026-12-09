<label>Cliente
    <select name="cliente_id" @error('cliente_id') aria-invalid="true" @enderror>
        <option value="">Selecciona…</option>
        @foreach ($clientes as $c)
            <option value="{{ $c->id }}"
                @selected(old('cliente_id', $alquiler->cliente_id) == $c->id)>
                {{ $c->apellidos }}, {{ $c->nombres }} · {{ $c->documento }}
            </option>
        @endforeach
    </select>
    @error('cliente_id') <small>{{ $message }}</small> @enderror
</label>

<label>Encargado de almacén
    <select name="personal_almacen_id"
            @error('personal_almacen_id') aria-invalid="true" @enderror>
        <option value="">Selecciona…</option>
        @foreach ($encargados as $e)
            <option value="{{ $e->id }}"
                @selected(old('personal_almacen_id', $alquiler->personal_almacen_id) == $e->id)>
                {{ $e->apellidos }}, {{ $e->nombres }} · {{ $e->turno }}
            </option>
        @endforeach
    </select>
    @error('personal_almacen_id') <small>{{ $message }}</small> @enderror
</label>

<div class="grid">
    <label>Fecha
        <input type="date" name="fecha" value="{{ old('fecha', $fecha) }}"
               @error('fecha') aria-invalid="true" @enderror>
        @error('fecha') <small>{{ $message }}</small> @enderror
    </label>
    <label>Hora de entrega
        <select name="hora" @error('hora') aria-invalid="true" @enderror>
            <option value="">Selecciona…</option>
            @foreach ($turnos as $t)
                <option value="{{ $t }}" @selected(old('hora', $hora) === $t)>
                    {{ $t }}
                </option>
            @endforeach
        </select>
        @error('hora') <small>{{ $message }}</small> @enderror
        @error('fecha_salida') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>Detalle del equipo de trekking
    <input name="equipo_detalle" maxlength="200" value="{{ old('equipo_detalle', $alquiler->equipo_detalle) }}"
           @error('equipo_detalle') aria-invalid="true" @enderror>
    @error('equipo_detalle') <small>{{ $message }}</small> @enderror
</label>