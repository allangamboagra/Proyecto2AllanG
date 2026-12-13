<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Laboratorio') · Administrador de inventario</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
</head>
<body>
<div class="app">
    <aside class="menu">
        <div class="menu-marca">SIGEL</div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('inicio') ? 'activo' : '' }}" href="{{ route('inicio') }}">Inicio</a>
            <a class="nav-link {{ request()->routeIs('equipos.*') ? 'activo' : '' }}" href="{{ route('equipos.index') }}">Equipos</a>
            <a class="nav-link {{ request()->routeIs('prestamos.*') ? 'activo' : '' }}" href="{{ route('prestamos.index') }}">Préstamos</a>
        </nav>
        <div class="menu-usuario">
            <div>{{ auth()->user()->name }}</div>
            <small>{{ auth()->user()->role->name }}</small>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button class="btn btn-sm btn-outline-light" type="submit">Cerrar sesión</button>
            </form>
        </div>
    </aside>

    <main class="contenido">
        @if (session('ok'))
            <div class="alert alert-success">{{ session('ok') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </main>
</div>
</body>
</html>
