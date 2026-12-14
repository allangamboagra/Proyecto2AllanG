@extends('layouts.app')

@section('titulo', $equipo->exists ? 'Editar equipo' : 'Nuevo equipo')

@section('contenido')
    <h1>{{ $equipo->exists ? 'Editar equipo' : 'Nuevo equipo' }}</h1>

    <form method="POST"
          action="{{ $equipo->exists ? route('equipos.update', $equipo) : route('equipos.store') }}"
          class="bg-white p-4 rounded shadow-sm" style="max-width: 640px;">
        @csrf
        @if ($equipo->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="code">Código</label>
            <input id="code" name="code" class="form-control" maxlength="30" required value="{{ old('code', $equipo->code) }}">
        </div>

        <div class="form-group">
            <label for="name">Nombre</label>
            <input id="name" name="name" class="form-control" maxlength="100" required value="{{ old('name', $equipo->name) }}">
        </div>

        <div class="form-group">
            <label for="category_id">Categoría</label>
            <select id="category_id" name="category_id" class="form-control" required>
                <option value="">Selecciona una categoría</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('category_id', $equipo->category_id) == $categoria->id)>
                        {{ $categoria->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="status">Estado</label>
            <select id="status" name="status" class="form-control" required>
                @foreach (['disponible' => 'Disponible', 'mantenimiento' => 'Mantenimiento', 'baja' => 'Baja'] as $valor => $texto)
                    <option value="{{ $valor }}" @selected(old('status', $equipo->status ?? 'disponible') === $valor)>{{ $texto }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-verde" type="submit">Guardar</button>
        <a href="{{ route('equipos.index') }}" class="btn btn-link">Cancelar</a>
    </form>
@endsection
