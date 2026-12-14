@extends('layouts.app')

@section('titulo', 'Equipos')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Equipos</h1>
        @if (auth()->user()->role->name === 'admin')
            <a href="{{ route('equipos.create') }}" class="btn btn-verde">Nuevo equipo</a>
        @endif
    </div>

    <form method="GET" action="{{ route('equipos.index') }}" class="form-inline mb-3">
        <input type="search" name="buscar" value="{{ $buscar }}" class="form-control mr-2" placeholder="Código o nombre">
        <select name="por_pagina" class="form-control mr-2">
            @foreach ([5, 10, 25, 50] as $opcion)
                <option value="{{ $opcion }}" @selected($porPagina === $opcion)>{{ $opcion }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-secondary" type="submit">Buscar</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white">
            <thead class="thead-verde">
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($equipos as $equipo)
                    <tr>
                        <td>{{ $equipo->code }}</td>
                        <td>{{ $equipo->name }}</td>
                        <td>{{ $equipo->category?->name }}</td>
                        <td>{{ $equipo->status }}</td>
                        <td>
                            <a href="{{ route('equipos.show', $equipo) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay equipos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $equipos->links('pagination::bootstrap-4') }}
@endsection
