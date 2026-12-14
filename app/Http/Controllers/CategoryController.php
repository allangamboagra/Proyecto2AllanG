<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Lista las categorías con búsqueda por nombre y paginación.
     */
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));

        $categorias = Category::query()
            ->when($buscar !== '', fn ($consulta) => $consulta->where('name', 'like', '%'.addcslashes($buscar, '%_\\').'%'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('categorias.index', compact('categorias', 'buscar'));
    }

    public function create(): View
    {
        return view('categorias.form', ['categoria' => new Category()]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated());

        return redirect()->route('categorias.index')->with('ok', 'Categoría guardada.');
    }

    public function edit(Category $category): View
    {
        return view('categorias.form', ['categoria' => $category]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('categorias.index')->with('ok', 'Categoría actualizada.');
    }

    /**
     * Borrado lógico, como en el Proyecto 1.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('categorias.index')->with('ok', 'Categoría eliminada.');
    }
}
