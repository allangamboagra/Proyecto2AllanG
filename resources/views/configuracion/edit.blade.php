@extends('layouts.app')

@section('titulo', 'Configuración')

@section('contenido')
    <h1>Configuración</h1>

    <form method="POST" action="{{ route('configuracion.update') }}" class="bg-white p-4 rounded shadow-sm" style="max-width: 560px;">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="dias_anticipacion">Días máximos de anticipación para reservar</label>
            <input id="dias_anticipacion" name="dias_anticipacion" type="number" min="0" max="365" class="form-control" required
                   value="{{ old('dias_anticipacion', $dias) }}">
        </div>

        <button class="btn btn-verde" type="submit">Guardar</button>
    </form>
@endsection
