@extends('layouts.app')

@section('titulo', $usuario->exists ? 'Editar usuario' : 'Nuevo usuario')

@section('contenido')
    <h1>{{ $usuario->exists ? 'Editar usuario' : 'Nuevo usuario' }}</h1>

    <form method="POST"
          action="{{ $usuario->exists ? route('usuarios.update', $usuario) : route('usuarios.store') }}"
          class="bg-white p-4 rounded shadow-sm" style="max-width: 560px;">
        @csrf
        @if ($usuario->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="name">Nombre</label>
            <input id="name" name="name" class="form-control" maxlength="100" required value="{{ old('name', $usuario->name) }}">
        </div>

        <div class="form-group">
            <label for="email">Correo</label>
            <input id="email" name="email" type="email" class="form-control" maxlength="150" required value="{{ old('email', $usuario->email) }}">
        </div>

        <div class="form-group">
            <label for="role_id">Rol</label>
            <select id="role_id" name="role_id" class="form-control" required>
                <option value="">Selecciona un rol</option>
                @foreach ($roles as $rol)
                    <option value="{{ $rol->id }}" @selected(old('role_id', $usuario->role_id) == $rol->id)>{{ ucfirst($rol->name) }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="password">Contraseña {{ $usuario->exists ? '(déjala vacía para no cambiarla)' : '' }}</label>
            <input id="password" name="password" type="password" class="form-control" minlength="8" {{ $usuario->exists ? '' : 'required' }}>
            <small class="form-text text-muted">Mínimo 8 caracteres.</small>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="active" id="active" value="1" @checked(old('active', $usuario->active))>
            <label class="form-check-label" for="active">Activo</label>
        </div>

        <button class="btn btn-verde" type="submit">Guardar</button>
        <a href="{{ route('usuarios.index') }}" class="btn btn-link">Cancelar</a>
    </form>
@endsection
