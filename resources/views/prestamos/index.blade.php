@extends('layouts.app')

@section('titulo', 'Préstamos')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Préstamos</h1>
        @if (auth()->user()->role->name === 'operador')
            <a href="{{ route('prestamos.create') }}" class="btn btn-verde">Nueva solicitud</a>
        @endif
    </div>

    <form method="GET" action="{{ route('prestamos.index') }}" class="form-inline mb-3">
        <select name="estado" class="form-control mr-2">
            <option value="">Todos los estados</option>
            @foreach ($estados as $valor)
                <option value="{{ $valor }}" @selected($estado === $valor)>{{ ucfirst($valor) }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-secondary" type="submit">Filtrar</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white">
            <thead class="thead-verde">
                <tr>
                    <th>#</th>
                    <th>Solicitante</th>
                    <th>Equipos</th>
                    <th>Desde</th>
                    <th>Hasta</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($prestamos as $prestamo)
                    <tr>
                        <td>{{ $prestamo->id }}</td>
                        <td>{{ $prestamo->user->name }}</td>
                        <td>{{ $prestamo->equipment->count() }}</td>
                        <td>{{ $prestamo->start_date->format('d/m/Y') }}</td>
                        <td>{{ $prestamo->end_date->format('d/m/Y') }}</td>
                        <td>{{ ucfirst($prestamo->status) }}</td>
                        <td>
                            <a href="{{ route('prestamos.show', $prestamo) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay préstamos con ese filtro.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $prestamos->links('pagination::bootstrap-4') }}
@endsection
