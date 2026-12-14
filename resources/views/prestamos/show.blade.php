@extends('layouts.app')

@section('titulo', 'Préstamo #'.$loan->id)

@section('contenido')
    @php
        $acciones = [
            'aprobado' => 'Aprobar',
            'entregado' => 'Marcar como entregado',
            'devuelto' => 'Marcar como devuelto',
            'cancelado' => 'Cancelar',
        ];
    @endphp

    <h1>Préstamo #{{ $loan->id }}</h1>

    <dl class="row bg-white p-3 rounded shadow-sm">
        <dt class="col-sm-3">Solicitante</dt>
        <dd class="col-sm-9">{{ $loan->user->name }}</dd>
        <dt class="col-sm-3">Operador</dt>
        <dd class="col-sm-9">{{ $loan->operator?->name ?? 'Sin asignar' }}</dd>
        <dt class="col-sm-3">Fechas</dt>
        <dd class="col-sm-9">{{ $loan->start_date->format('d/m/Y') }} al {{ $loan->end_date->format('d/m/Y') }}</dd>
        <dt class="col-sm-3">Estado</dt>
        <dd class="col-sm-9">{{ ucfirst($loan->status) }}</dd>
    </dl>

    <h2 class="h5">Equipos</h2>
    <ul class="list-group mb-4">
        @foreach ($loan->equipment as $equipo)
            <li class="list-group-item">
                {{ $equipo->code }} · {{ $equipo->name }}
                @if ($equipo->pivot->return_date)
                    <small class="text-muted">(devuelto {{ $equipo->pivot->return_date->format('d/m/Y') }})</small>
                @endif
            </li>
        @endforeach
    </ul>

    @if (auth()->user()->role->name === 'operador')
    @foreach ($siguientes as $estadoSiguiente)
        <form method="POST" action="{{ route('prestamos.estado', $loan) }}" class="d-inline"
              @if ($estadoSiguiente === 'cancelado') onsubmit="return confirm('¿Cancelar este préstamo? Se borrará.')" @endif>
            @csrf
            <input type="hidden" name="estado" value="{{ $estadoSiguiente }}">
            <button class="btn {{ $estadoSiguiente === 'cancelado' ? 'btn-outline-danger' : 'btn-verde' }}" type="submit">
                {{ $acciones[$estadoSiguiente] }}
            </button>
        </form>
    @endforeach
    @endif

    <a href="{{ route('prestamos.index') }}" class="btn btn-link">Volver al listado</a>
@endsection
