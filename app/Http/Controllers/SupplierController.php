<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Lista los proveedores con búsqueda por nombre y paginación.
     */
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));

        $proveedores = Supplier::query()
            ->when($buscar !== '', fn ($consulta) => $consulta->where('name', 'like', '%'.addcslashes($buscar, '%_\\').'%'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('proveedores.index', compact('proveedores', 'buscar'));
    }

    public function create(): View
    {
        return view('proveedores.form', ['proveedor' => new Supplier()]);
    }

    public function store(SupplierRequest $request): RedirectResponse
    {
        Supplier::create($request->validated());

        return redirect()->route('proveedores.index')->with('ok', 'Proveedor guardado.');
    }

    public function edit(Supplier $supplier): View
    {
        return view('proveedores.form', ['proveedor' => $supplier]);
    }

    public function update(SupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($request->validated());

        return redirect()->route('proveedores.index')->with('ok', 'Proveedor actualizado.');
    }

    /**
     * Borrado lógico, igual que categorías y usuarios.
     */
    public function destroy(Supplier $supplier): RedirectResponse
    {
        $supplier->delete();

        return redirect()->route('proveedores.index')->with('ok', 'Proveedor eliminado.');
    }
}
