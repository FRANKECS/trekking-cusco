@extends('layouts.app')

@section('titulo', 'Programar alquiler')

@section('contenido')
    <h1>Programar alquiler</h1>
    <p>Cada bloque de entrega dura {{ \App\Models\Alquiler::DURACION_MINUTOS }} minutos.</p>

    <form method="POST" action="{{ route('alquileres.store') }}" novalidate>
        @csrf
        @include('alquileres._form')
        <div class="acciones">
            <button type="submit">Programar</button>
            <a href="{{ route('alquileres.index') }}">Cancelar</a>
        </div>
    </form>
@endsection