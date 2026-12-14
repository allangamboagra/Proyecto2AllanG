@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Categorías</h1>
        <a href="{{ route('categorias.create') }}" class="btn btn-verde">Nueva categoría</a>
    </div>

    <form method="GET" action="{{ route('categorias.index') }}" class="form-inline mb-3">
        <input type="search" name="buscar" value="{{ $buscar }}" class="form-control mr-2" placeholder="Nombre de categoría">
        <button class="btn btn-outline-secondary" type="submit">Buscar</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white">
            <thead class="thead-verde">
                <tr>
                    <th>Nombre</th>
                    <th>Días máximos de préstamo</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categorias as $categoria)
                    <tr>
                        <td>{{ $categoria->name }}</td>
                        <td>{{ $categoria->max_loan_days }}</td>
                        <td>
                            <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                            <form method="POST" action="{{ route('categorias.destroy', $categoria) }}" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar esta categoría?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No hay categorías registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $categorias->links('pagination::bootstrap-4') }}
@endsection
