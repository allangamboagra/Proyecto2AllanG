<?php

namespace App\Http\Controllers;

use App\Http\Requests\EquipmentRequest;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Loan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EquipmentController extends Controller
{
    private const OPCIONES_POR_PAGINA = [5, 10, 25, 50];

    /**
     * Lista los equipos con búsqueda por código o nombre y paginación.
     */
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $porPagina = (int) $request->query('por_pagina', 10);

        if (! in_array($porPagina, self::OPCIONES_POR_PAGINA, true)) {
            $porPagina = 10;
        }

        $equipos = Equipment::with('category')
            ->when($buscar !== '', function ($consulta) use ($buscar) {
                $patron = '%'.addcslashes($buscar, '%_\\').'%';

                $consulta->where(function ($q) use ($patron) {
                    $q->where('code', 'like', $patron)
                        ->orWhere('name', 'like', $patron);
                });
            })
            ->orderBy('code')
            ->paginate($porPagina)
            ->withQueryString();

        return view('equipos.index', compact('equipos', 'buscar', 'porPagina'));
    }

    /**
     * Muestra el formulario de un equipo nuevo.
     */
    public function create(): View
    {
        return view('equipos.form', [
            'equipo' => new Equipment(),
            'categorias' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Guarda un equipo nuevo.
     */
    public function store(EquipmentRequest $request): RedirectResponse
    {
        $equipo = Equipment::create($request->validated());

        return redirect()->route('equipos.show', $equipo)->with('ok', 'Equipo creado.');
    }

    /**
     * Muestra el detalle de un equipo con sus fotos.
     */
    public function show(Equipment $equipment): View
    {
        $equipment->load(['category', 'images']);

        return view('equipos.show', compact('equipment'));
    }

    /**
     * Muestra el formulario para editar un equipo.
     */
    public function edit(Equipment $equipment): View
    {
        return view('equipos.form', [
            'equipo' => $equipment,
            'categorias' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Actualiza un equipo.
     */
    public function update(EquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $equipment->update($request->validated());

        return redirect()->route('equipos.show', $equipment)->with('ok', 'Equipo actualizado.');
    }

    /**
     * Elimina un equipo (borrado lógico). No se permite si tiene préstamos activos.
     */
    public function destroy(Equipment $equipment): RedirectResponse
    {
        $prestamoActivo = DB::table('loan_items')
            ->join('loans', 'loans.id', '=', 'loan_items.loan_id')
            ->where('loan_items.equipment_id', $equipment->id)
            ->whereIn('loans.status', [Loan::SOLICITADO, Loan::APROBADO, Loan::ENTREGADO])
            ->exists();

        if ($prestamoActivo) {
            return back()->withErrors([
                'equipo' => 'No se puede eliminar: el equipo tiene préstamos activos.',
            ]);
        }

        $equipment->delete();

        return redirect()->route('equipos.index')->with('ok', 'Equipo eliminado.');
    }
}
