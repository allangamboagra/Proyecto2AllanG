@extends('layouts.app')

@section('titulo', $equipment->name)

@section('contenido')
    @php
        $esAdmin = auth()->user()->role->name === 'admin';
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>{{ $equipment->name }}</h1>
        @if ($esAdmin)
            <div>
                <a href="{{ route('equipos.edit', $equipment) }}" class="btn btn-outline-secondary">Editar</a>
                <form method="POST" action="{{ route('equipos.destroy', $equipment) }}" class="d-inline"
                      onsubmit="return confirm('¿Eliminar este equipo?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger" type="submit">Eliminar</button>
                </form>
            </div>
        @endif
    </div>

    <dl class="row bg-white p-3 rounded shadow-sm">
        <dt class="col-sm-3">Código</dt>
        <dd class="col-sm-9">{{ $equipment->code }}</dd>
        <dt class="col-sm-3">Categoría</dt>
        <dd class="col-sm-9">{{ $equipment->category?->name }}</dd>
        <dt class="col-sm-3">Estado</dt>
        <dd class="col-sm-9">{{ $equipment->status }}</dd>
    </dl>

    <h2 class="h5">Fotos</h2>
    <div class="row">
        @forelse ($equipment->images as $imagen)
            <div class="col-6 col-md-3 mb-3">
                <img src="{{ route('equipos.imagen', $imagen) }}" class="img-fluid rounded" alt="Foto de {{ $equipment->name }}">
                @if ($esAdmin)
                    <form method="POST" action="{{ route('equipos.imagenes.destroy', $imagen) }}" class="mt-1"
                          onsubmit="return confirm('¿Quitar esta foto?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Quitar</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-muted">Este equipo no tiene fotos.</p>
        @endforelse
    </div>

    @if ($esAdmin && $equipment->images->count() < 5)
        <form method="POST" action="{{ route('equipos.imagenes.store', $equipment) }}" enctype="multipart/form-data" class="mt-3">
            @csrf
            <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp" required>
            <button class="btn btn-verde btn-sm" type="submit">Subir foto</button>
            <small class="form-text text-muted">JPG, PNG o WEBP, máximo 2 MB. Hasta 5 fotos por equipo.</small>
        </form>
    @endif
@endsection
