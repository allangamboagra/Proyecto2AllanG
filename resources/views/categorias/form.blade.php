@extends('layouts.app')

@section('titulo', $categoria->exists ? 'Editar categoría' : 'Nueva categoría')

@section('contenido')
    <h1>{{ $categoria->exists ? 'Editar categoría' : 'Nueva categoría' }}</h1>

    <form method="POST"
          action="{{ $categoria->exists ? route('categorias.update', $categoria) : route('categorias.store') }}"
          class="bg-white p-4 rounded shadow-sm" style="max-width: 560px;">
        @csrf
        @if ($categoria->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="name">Nombre</label>
            <input id="name" name="name" class="form-control" maxlength="100" required value="{{ old('name', $categoria->name) }}">
        </div>

        <div class="form-group">
            <label for="max_loan_days">Días máximos de préstamo</label>
            <input id="max_loan_days" name="max_loan_days" type="number" min="1" max="365" class="form-control" required
                   value="{{ old('max_loan_days', $categoria->max_loan_days) }}">
        </div>

        <button class="btn btn-verde" type="submit">Guardar</button>
        <a href="{{ route('categorias.index') }}" class="btn btn-link">Cancelar</a>
    </form>
@endsection
