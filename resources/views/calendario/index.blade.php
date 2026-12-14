@extends('layouts.app')

@section('titulo', 'Calendario')

@section('contenido')
    @php
        $anterior = $semana->copy()->subWeek()->toDateString();
        $siguiente = $semana->copy()->addWeek()->toDateString();
        $finSemana = $semana->copy()->addDays(6);
    @endphp

    <h1>Calendario de disponibilidad</h1>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div class="mb-2">
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('calendario.index', ['semana' => $anterior, 'categoria' => $categoriaId]) }}">← Semana anterior</a>
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('calendario.index', ['categoria' => $categoriaId]) }}">Hoy</a>
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('calendario.index', ['semana' => $siguiente, 'categoria' => $categoriaId]) }}">Semana siguiente →</a>
        </div>
        <strong class="mb-2">{{ $semana->format('d/m/Y') }} al {{ $finSemana->format('d/m/Y') }}</strong>
    </div>

    <form method="GET" action="{{ route('calendario.index') }}" class="form-inline mb-3">
        <input type="hidden" name="semana" value="{{ $semana->toDateString() }}">
        <label for="categoria" class="mr-2">Categoría</label>
        <select id="categoria" name="categoria" class="form-control mr-2">
            <option value="">Todas</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected($categoriaId === $categoria->id)>{{ $categoria->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-secondary" type="submit">Filtrar</button>
    </form>

    <p class="small mb-2">
        <span class="badge badge-success">Libre</span>
        <span class="badge badge-danger">Ocupado</span>
        <span class="badge badge-secondary">No disponible</span>
        <span class="badge badge-light border">Fuera de rango</span>
    </p>

    <x-calendario-semana :calendario="$calendario" :puede-reservar="$puedeReservar" />

    @unless ($puedeReservar)
        <p class="text-muted small mt-2">Solo el operador puede reservar desde el calendario.</p>
    @endunless
@endsection
