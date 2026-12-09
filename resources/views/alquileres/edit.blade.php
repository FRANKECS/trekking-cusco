@extends('layouts.app')

@section('titulo', 'Editar alquiler #' . $alquiler->id)

@section('contenido')
    <h1>Editar alquiler #{{ $alquiler->id }}</h1>

    <form method="POST" action="{{ route('alquileres.update', $alquiler) }}" novalidate>
        @csrf
        @method('PUT')
        @include('alquileres._form')
        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('alquileres.show', $alquiler) }}">Cancelar</a>
        </div>
    </form>
@endsection