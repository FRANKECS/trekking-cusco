@extends('layouts.app')

@section('titulo', 'Editar personal de almacén')

@section('contenido')
    <h1>Editar personal de almacén</h1>

    <form method="POST" action="{{ route('personal-almacen.update', $trabajador) }}" novalidate>
        @csrf
        @method('PUT')
        @include('personal-almacen._form')

        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('personal-almacen.show', $trabajador) }}">Cancelar</a>
        </div>
    </form>
@endsection