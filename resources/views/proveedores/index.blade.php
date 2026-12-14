@extends('layouts.app')

@section('titulo', 'Proveedores')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Proveedores</h1>
        <a href="{{ route('proveedores.create') }}" class="btn btn-verde">Nuevo proveedor</a>
    </div>

    <form method="GET" action="{{ route('proveedores.index') }}" class="form-inline mb-3">
        <input type="search" name="buscar" value="{{ $buscar }}" class="form-control mr-2" placeholder="Nombre del proveedor">
        <button class="btn btn-outline-secondary" type="submit">Buscar</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white">
            <thead class="thead-verde">
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($proveedores as $proveedor)
                    <tr>
                        <td>{{ $proveedor->name }}</td>
                        <td>{{ $proveedor->email ?? '—' }}</td>
                        <td>{{ $proveedor->phone ?? '—' }}</td>
                        <td>{{ $proveedor->address ?? '—' }}</td>
                        <td>
                            <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                            <form method="POST" action="{{ route('proveedores.destroy', $proveedor) }}" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este proveedor?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay proveedores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $proveedores->links('pagination::bootstrap-4') }}
@endsection
