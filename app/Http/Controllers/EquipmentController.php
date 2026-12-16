<?php

namespace App\Http\Controllers;

use App\Http\Middleware\PreferenciasCookie;
use App\Http\Requests\EquipmentRequest;
use App\Models\Category;
use App\Models\Equipment;
use App\Services\LoanService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function __construct(private LoanService $prestamos)
    {
    }

    /**
     * Lista los equipos con búsqueda por código o nombre y paginación.
     */
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $porPagina = PreferenciasCookie::porPagina($request);

        $equipos = Equipment::with('category')
            ->buscar($buscar)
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
        if ($this->prestamos->equipoTienePrestamosActivos($equipment)) {
            return back()->withErrors([
                'equipo' => 'No se puede eliminar: el equipo tiene préstamos activos.',
            ]);
        }

        $equipment->delete();

        return redirect()->route('equipos.index')->with('ok', 'Equipo eliminado.');
    }
}
