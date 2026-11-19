@extends('layouts.app')

@section('title', 'Registrar Cliente')

@section('content')
    <h2>Registrar Nuevo Cliente</h2>

    <article>
        <form method="POST" action="{{ route('clientes.store') }}">
            @csrf

            <div class="grid">
                <label>
                    Documento (DNI / Pasaporte) *
                    <input type="text" name="documento" value="{{ old('documento') }}" required maxlength="20">
                </label>

                <label>
                    Nacionalidad *
                    <input type="text" name="nacionalidad" value="{{ old('nacionalidad', 'Peruana') }}" required maxlength="60">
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
                    Fecha de Nacimiento (Mayor de 18 años) *
                    <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" max="{{ now()->subYears(18)->format('Y-m-d') }}" required>
                </label>

                <label>
                    Teléfono / WhatsApp
                    <input type="text" name="telefono" value="{{ old('telefono') }}" maxlength="25">
                </label>

                <label>
                    Correo Electrónico
                    <input type="email" name="correo" value="{{ old('correo') }}" maxlength="120">
                </label>
            </div>

            <div class="acciones">
                <button type="submit">Guardar Cliente</button>
                <a href="{{ route('clientes.index') }}" role="button" class="secondary">Cancelar</a>
            </div>
        </form>
    </article>
@endsection