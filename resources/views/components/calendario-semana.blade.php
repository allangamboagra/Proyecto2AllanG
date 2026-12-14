@props(['calendario', 'puedeReservar' => false])

@php
    $clases = [
        'libre' => 'table-success',
        'ocupado' => 'table-danger',
        'no_disponible' => 'table-secondary',
        'fuera_de_rango' => 'table-light',
    ];
    $textos = [
        'libre' => 'Libre',
        'ocupado' => 'Ocupado',
        'no_disponible' => 'No disponible',
        'fuera_de_rango' => 'Fuera de rango',
    ];
@endphp

<div class="table-responsive">
    <table class="table table-bordered bg-white text-center mb-0">
        <thead class="thead-verde">
            <tr>
                <th class="text-left">Equipo</th>
                @foreach ($calendario['dias'] as $dia)
                    <th>{{ $dia['etiqueta'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($calendario['filas'] as $fila)
                <tr>
                    <td class="text-left">
                        <strong>{{ $fila['equipo']->code }}</strong><br>
                        <small class="text-muted">{{ $fila['equipo']->name }}</small>
                    </td>
                    @foreach ($fila['celdas'] as $celda)
                        <td class="{{ $clases[$celda['estado']] }}">
                            @if ($celda['estado'] === 'libre' && $puedeReservar)
                                <a class="btn btn-sm btn-outline-success"
                                   href="{{ route('prestamos.create', ['equipo' => $fila['equipo']->id, 'inicio' => $celda['fecha']]) }}">Reservar</a>
                            @else
                                <small>{{ $textos[$celda['estado']] }}</small>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($calendario['dias']) + 1 }}">No hay equipos para mostrar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
