<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', View::yieldContent('titulo', 'Inicio')) · Trekking Cusco</title>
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
        nav form   { margin: 0; }
        nav button { margin: 0; padding: .35rem .9rem; }
        .badge {
            display: inline-block;
            padding: 0.15rem 0.55rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .badge-success { background: #e8f5e9; color: #1b5e20; }
        .badge-warning { background: #fff8e1; color: #f57f17; }
        .badge-info    { background: #e3f2fd; color: #0d47a1; }
        .badge-danger  { background: #ffebee; color: #b71c1c; }
        mark.estado-activo {
            background: #d4edda;
            color: #155724;
            padding: 0.15rem 0.5rem;
            border-radius: 0.25rem;
        }
        mark.estado-inactivo {
            background: #e2e3e5;
            color: #383d41;
            padding: 0.15rem 0.5rem;
            border-radius: 0.25rem;
        }
        .est-pendiente  { background: #fbf4e6; color: #8a5a00; }
        .est-confirmado { background: #e6f2ea; color: #1f6b45; }
        .est-devuelto   { background: #e8f0f8; color: #2d5b8a; }
        .est-cancelado  { background: #f6e3e3; color: #b3261e; }
        .acciones {
            display: flex;
            gap: 0.4rem;
            flex-wrap: wrap;
            align-items: center;
        }
        .acciones form {
            margin: 0;
        }
        .btn-sm {
            padding: 0.25rem 0.6rem;
            font-size: 0.82rem;
            margin-bottom: 0;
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

            @auth
                <ul>
                    <li><a href="{{ route('home') }}">Inicio</a></li>
                    <li><a href="{{ route('clientes.index') }}">Clientes</a></li>
                    @if (auth()->user()->tieneRol('administrador'))
                        <li><a href="{{ route('personal-almacen.index') }}">Personal Almacén</a></li>
                        @if (Route::has('usuarios.index'))
                            <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
                        @endif
                    @endif
                    <li><a href="{{ route('alquileres.index') }}">Alquileres</a></li>
                    @if (Route::has('agenda'))
                        <li><a href="{{ route('agenda') }}">Agenda</a></li>
                    @endif
                    <li><a href="{{ route('devoluciones.index') }}">Devoluciones</a></li>
                </ul>
                <ul>
                    <li><small>{{ auth()->user()->name }} · {{ auth()->user()->nombreRol() }}</small></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="secondary outline">Salir</button>
                        </form>
                    </li>
                </ul>
            @endauth
        </nav>
    </header>

    <main class="container">
        @if(session('success') || session('ok'))
            <article style="background-color: #e8f5e9; border-left: 4px solid #2e7d32; color: #1b5e20;">
                {{ session('success') ?? session('ok') }}
            </article>
        @endif

        @if(session('error'))
            <article style="background-color: #ffebee; border-left: 4px solid #c62828; color: #b71c1c;">
                {{ session('error') }}
            </article>
        @endif

        @if($errors->any())
            <article style="background-color: #fff3e0; border-left: 4px solid #ef6c00; color: #e65100;">
                <strong>Corrige los siguientes errores:</strong>
                <ul style="margin-bottom: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </article>
        @endif

        @yield('content')
        @yield('contenido')
    </main>

    <footer class="container">
        <p>Sistema de Alquiler de Equipos de Trekking · Cusco, Perú &copy; {{ date('Y') }}</p>
    </footer>
</body>
</html>