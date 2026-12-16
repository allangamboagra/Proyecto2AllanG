<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\UsuarioService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private UsuarioService $usuarios)
    {
    }

    /**
     * Lista los usuarios con búsqueda por nombre o correo y paginación.
     */
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));

        $usuarios = User::with('role')
            ->buscar($buscar)
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('usuarios.index', compact('usuarios', 'buscar'));
    }

    public function create(): View
    {
        return view('usuarios.form', [
            'usuario' => new User(['active' => true]),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()->route('usuarios.index')->with('ok', 'Usuario guardado.');
    }

    public function edit(User $user): View
    {
        return view('usuarios.form', [
            'usuario' => $user,
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->usuarios->actualizar($user, $request->validated());

        return redirect()->route('usuarios.index')->with('ok', 'Usuario actualizado.');
    }

    /**
     * Borrado lógico. La regla de no eliminarse a uno mismo está en UsuarioService.
     */
    public function destroy(User $user): RedirectResponse
    {
        $this->usuarios->eliminar($user, auth()->id());

        return redirect()->route('usuarios.index')->with('ok', 'Usuario eliminado.');
    }
}
