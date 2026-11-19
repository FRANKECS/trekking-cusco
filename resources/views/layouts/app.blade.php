<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inicio') · Trekking Cusco</title>
    <!-- Pico CSS (estilo limpio sin configuración extra) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        :root {
            --pico-primary: #1b5e20;
            --pico-primary-hover: #144317;
        }
        nav {
            border-bottom: 1px solid #e0e0e0;
            margin-bottom: 1.5rem;
        }
        footer {
            margin-top: 3rem;
            padding-top: 1rem;
            border-top: 1px solid #e0e0e0;
            text-align: center;
            font-size: 0.9rem;
            color: #666;
        }
    </style>
</head>
<body>
    <header class="container">
        <nav>
            <ul>
                <li><strong>🏔️ Trekking Cusco</strong></li>
            </ul>
            <ul>
                <li><a href="{{ route('home') }}">Inicio</a></li>
                <li><a href="#">Equipos</a></li>
                <li><a href="#">Clientes</a></li>
                <li><a href="#">Alquileres</a></li>
                <li><a href="#">Almacén</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        @if(session('success'))
            <article style="background-color: #e8f5e9; border-left: 4px solid #2e7d32; color: #1b5e20;">
                {{ session('success') }}
            </article>
        @endif

        @yield('content')
    </main>

    <footer class="container">
        <p>Sistema de Alquiler de Equipos de Trekking · Cusco, Perú &copy; {{ date('Y') }}</p>
    </footer>
</body>
</html>