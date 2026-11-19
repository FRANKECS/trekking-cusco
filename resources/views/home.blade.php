@extends('layouts.app')

@section('title', 'Panel Principal')

@section('content')
    <hgroup>
        <h1>Sistema de Alquiler de Equipos de Trekking</h1>
        <p>Gestión de inventario, reservas, entregas y devoluciones en Cusco.</p>
    </hgroup>

    <div class="grid">
        <article>
            <header><strong>🎒 Catálogo de Equipos</strong></header>
            <p>Control de carpas, bolsas de dormir, bastones, mochilas y estado técnico (disponible, alquilado o mantenimiento).</p>
            <footer><small>Rol: Administrador / Almacén</small></footer>
        </article>

        <article>
            <header><strong>🧾 Mostrador y Alquileres</strong></header>
            <p>Registro rápido de turistas, reservas por días de ruta (Salkantay, Camino Inca, Ausangate) y cálculo de tarifas.</p>
            <footer><small>Rol: Ventas / Tienda</small></footer>
        </article>

        <article>
            <header><strong>🔧 Almacén y Devoluciones</strong></header>
            <p>Verificación de entrega, recepción de equipo al retorno de ruta, registro de daños y liberación de stock.</p>
            <footer><small>Rol: Encargado de Almacén</small></footer>
        </article>
    </div>
@endsection