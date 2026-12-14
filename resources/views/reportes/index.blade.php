@extends('layouts.app')

@section('titulo', 'Reportes')

@section('contenido')
    <h1>Reportes</h1>

    <ul class="nav nav-pills mb-3">
        @foreach ($reportes as $clave => $nombre)
            <li class="nav-item">
                <a class="nav-link {{ $reporte === $clave ? 'active' : '' }}" href="{{ route('reportes.index', ['reporte' => $clave]) }}">{{ $nombre }}</a>
            </li>
        @endforeach
    </ul>

    <form method="GET" action="{{ route('reportes.index') }}" class="form-inline mb-3">
        <input type="hidden" name="reporte" value="{{ $reporte }}">
        <label class="mr-2" for="desde">Desde</label>
        <input id="desde" type="date" name="desde" value="{{ $desde }}" class="form-control mr-2">
        <label class="mr-2" for="hasta">Hasta</label>
        <input id="hasta" type="date" name="hasta" value="{{ $hasta }}" class="form-control mr-2">

        @if ($reporte === 'usuario')
            <select name="usuario_id" class="form-control mr-2">
                <option value="">Todos los usuarios</option>
                @foreach ($usuarios as $usuario)
                    <option value="{{ $usuario->id }}" @selected($usuarioId === $usuario->id)>{{ $usuario->name }}</option>
                @endforeach
            </select>
        @endif

        <button class="btn btn-outline-secondary mr-2" type="submit">Filtrar</button>
        <a class="btn btn-verde mr-2" href="{{ route('reportes.csv', request()->except('page')) }}">Exportar CSV</a>
        <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Imprimir</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped bg-white">
            <thead class="thead-verde">
                <tr>
                    @foreach ($columnas as $columna)
                        <th>{{ $columna }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($resultados as $fila)
                    <tr>
                        @foreach ($fila as $celda)
                            <td>{{ $celda }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columnas) }}" class="text-center text-muted">No hay datos para este filtro.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $resultados->links('pagination::bootstrap-4') }}
@endsection
