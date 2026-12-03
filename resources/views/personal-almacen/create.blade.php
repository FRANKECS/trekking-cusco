@extends('layouts.app')

@section('titulo', 'Registrar personal de almacén')

@section('contenido')
    <h1>Registrar personal de almacén</h1>

    <form method="POST" action="{{ route('personal-almacen.store') }}" novalidate>
        @csrf
        @include('personal-almacen._form')

        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('personal-almacen.index') }}">Cancelar</a>
        </div>
    </form>
@endsection