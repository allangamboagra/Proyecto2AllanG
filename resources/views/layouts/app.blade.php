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
@php
    $rol = auth()->user()->role->name;
    $nombreRol = $rol === 'admin' ? 'Administrador' : 'Operador';
    // Igual que el Proyecto 1: cada rol ve solo sus opciones. Ocultar no reemplaza la validación en las rutas.
    $opciones = $rol === 'admin'
        ? ['Préstamos' => 'prestamos.index', 'Calendario' => 'calendario.index', 'Usuarios' => 'usuarios.index', 'Categorías' => 'categorias.index', 'Equipos' => 'equipos.index', 'Proveedores' => 'proveedores.index', 'Reportes' => 'reportes.index']
        : ['Préstamos' => 'prestamos.index', 'Calendario' => 'calendario.index', 'Equipos' => 'equipos.index'];
@endphp
<div class="app">
    <aside class="menu">
        <div class="menu-marca">Administrador de inventario</div>
        <nav class="nav flex-column">
            @foreach ($opciones as $nombre => $ruta)
                <a class="nav-link {{ request()->routeIs(str_replace('.index', '.*', $ruta)) ? 'activo' : '' }}" href="{{ route($ruta) }}">{{ $nombre }}</a>
            @endforeach
        </nav>

        <div class="menu-usuario text-center">
            @if ($rol === 'admin')
                <a href="{{ route('configuracion.edit') }}" class="btn btn-outline-light btn-sm mb-3">Configurar días</a>
            @endif

            <div class="font-weight-bold">{{ auth()->user()->name }}</div>
            <div>{{ $nombreRol }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button class="btn btn-outline-light btn-sm" type="submit">Cerrar sesión</button>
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
