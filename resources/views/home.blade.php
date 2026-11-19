@extends('layouts.app')

@section('title', 'Panel Principal')

@section('content')
    <hgroup>
        <h1>Sistema de Alquiler de Equipos de Trekking</h1>
        <p>Gestión de turistas, personal de almacén, reservas, entregas y devoluciones en Cusco.</p>
    </hgroup>

    <div class="grid">
        <article>
            <header><strong>🧳 Clientes Turistas</strong></header>
            <p>Registro de visitantes nacionales y extranjeros mayores de edad, documentos e historial de rutas.</p>
            <footer><a href="{{ route('clientes.index') }}" role="button" class="outline">Ir a Clientes</a></footer>
        </article>

        <article>
            <header><strong>👷 Personal de Almacén</strong></header>
            <p>Control de turnos, códigos de empleado, vinculación de cuentas y estado operativo activo/inactivo.</p>
            <footer><a href="{{ route('personal-almacen.index') }}" role="button" class="outline">Ir a Personal</a></footer>
        </article>

        <article>
            <header><strong>🧾 Alquileres de Equipos</strong></header>
            <p>Reservas y entregas de carpas, bolsas de dormir y bastones para Salkantay, Camino Inca y Ausangate.</p>
            <footer><a href="{{ route('alquileres.index') }}" role="button" class="outline">Ir a Alquileres</a></footer>
        </article>

        <article>
            <header><strong>🔧 Devoluciones</strong></header>
            <p>Recepción de equipos al retorno de ruta, revisión de estado técnico y cálculo de penalidades.</p>
            <footer><a href="{{ route('devoluciones.index') }}" role="button" class="outline">Ir a Devoluciones</a></footer>
        </article>
    </div>
@endsection