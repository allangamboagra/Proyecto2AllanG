<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CalendarioService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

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
        $categoriaId = $request->integer('categoria') ?: null;

        return view('calendario.index', $this->calendario->datosSemana($request->query('semana'), $categoriaId) + [
            'categorias' => Category::orderBy('name')->get(),
            'categoriaId' => $categoriaId,
            'puedeReservar' => $request->user()->tieneRol('operador'),
        ]);
    }
}
