@extends('layouts.app')

@section('titulo', 'Acceso denegado')

@section('contenido')
    <article style="background-color: #ffebee; border-left: 4px solid #c62828; color: #b71c1c;">
        <h1>403 · Acceso denegado</h1>
        <p>{{ $exception->getMessage() ?: 'No tienes permiso para ver esta página.' }}</p>
        <p>Tu rol actual es <strong>{{ auth()->user()?->nombreRol() }}</strong>.</p>
        <a href="{{ route('home') }}" role="button">Volver al inicio</a>
    </article>
@endsection