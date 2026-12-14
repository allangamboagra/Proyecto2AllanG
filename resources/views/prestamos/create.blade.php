@extends('layouts.app')

@section('titulo', 'Nueva solicitud')

@section('contenido')
    <h1>Nueva solicitud</h1>

    <form method="POST" action="{{ route('prestamos.store') }}" class="bg-white p-4 rounded shadow-sm" style="max-width: 720px;">
        @csrf

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="inicio">Fecha de inicio</label>
                <input id="inicio" type="date" name="inicio" class="form-control" required
                       min="{{ $minimo }}" max="{{ $maximo }}" value="{{ old('inicio', $inicio) }}">
            </div>
            <div class="form-group col-md-6">
                <label for="fin">Fecha de fin</label>
                <input id="fin" type="date" name="fin" class="form-control" required
                       min="{{ $minimo }}" max="{{ $maximo }}" value="{{ old('fin') }}">
            </div>
        </div>

        <fieldset class="form-group">
            <legend class="h6">Equipos disponibles</legend>
            @forelse ($equipos as $equipo)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="equipos[]"
                           id="equipo-{{ $equipo->id }}" value="{{ $equipo->id }}"
                           @checked(in_array($equipo->id, old('equipos', $seleccion)))>
                    <label class="form-check-label" for="equipo-{{ $equipo->id }}">
                        {{ $equipo->code }} · {{ $equipo->name }} ({{ $equipo->category?->name }})
                    </label>
                </div>
            @empty
                <p class="text-muted">No hay equipos disponibles.</p>
            @endforelse
        </fieldset>

        <button class="btn btn-verde" type="submit">Enviar solicitud</button>
        <a href="{{ route('prestamos.index') }}" class="btn btn-link">Cancelar</a>
    </form>
@endsection
