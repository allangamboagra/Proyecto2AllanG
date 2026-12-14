@extends('layouts.app')

@section('titulo', $proveedor->exists ? 'Editar proveedor' : 'Nuevo proveedor')

@section('contenido')
    <h1>{{ $proveedor->exists ? 'Editar proveedor' : 'Nuevo proveedor' }}</h1>

    <form method="POST"
          action="{{ $proveedor->exists ? route('proveedores.update', $proveedor) : route('proveedores.store') }}"
          class="bg-white p-4 rounded shadow-sm" style="max-width: 560px;">
        @csrf
        @if ($proveedor->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="name">Nombre</label>
            <input id="name" name="name" class="form-control" maxlength="150" required value="{{ old('name', $proveedor->name) }}">
        </div>

        <div class="form-group">
            <label for="email">Correo</label>
            <input id="email" name="email" type="email" class="form-control" maxlength="150" value="{{ old('email', $proveedor->email) }}">
        </div>

        <div class="form-group">
            <label for="phone">Teléfono</label>
            <input id="phone" name="phone" class="form-control" maxlength="30" value="{{ old('phone', $proveedor->phone) }}">
        </div>

        <div class="form-group">
            <label for="address">Dirección</label>
            <input id="address" name="address" class="form-control" maxlength="255" value="{{ old('address', $proveedor->address) }}">
        </div>

        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea id="description" name="description" class="form-control" rows="3" maxlength="2000">{{ old('description', $proveedor->description) }}</textarea>
        </div>

        <button class="btn btn-verde" type="submit">Guardar</button>
        <a href="{{ route('proveedores.index') }}" class="btn btn-link">Cancelar</a>
    </form>
@endsection
