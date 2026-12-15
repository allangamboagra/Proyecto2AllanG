<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CalendarioService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CalendarioController extends Controller
{
    public function __construct(private CalendarioService $calendario)
    {
    }

    /**
     * Muestra la semana pedida (?semana=Y-m-d) y el filtro por categoría.
     * Cualquier usuario autenticado puede verla; solo el operador puede reservar desde aquí.
     */
    public function index(Request $request): View
    {
        $semana = $this->fechaValida($request->query('semana')) ?? Carbon::today();
        $categoriaId = $request->integer('categoria') ?: null;

        return view('calendario.index', [
            'semana' => $semana->copy()->startOfWeek(Carbon::MONDAY),
            'calendario' => $this->calendario->semana($semana, $categoriaId),
            'categorias' => Category::orderBy('name')->get(),
            'categoriaId' => $categoriaId,
            'puedeReservar' => $request->user()->role->name === 'operador',
        ]);
    }

    private function fechaValida(mixed $valor): ?Carbon
    {
        if (! is_string($valor) || $valor === '') {
            return null;
        }

        try {
            $fecha = Carbon::createFromFormat('!Y-m-d', $valor);
        } catch (\Throwable) {
            return null;
        }

        return ($fecha !== false && $fecha->format('Y-m-d') === $valor) ? $fecha : null;
    }
}
