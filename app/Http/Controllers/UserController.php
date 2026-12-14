<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Lista los usuarios con búsqueda por nombre o correo y paginación.
     */
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));

        $usuarios = User::with('role')
            ->when($buscar !== '', function ($consulta) use ($buscar) {
                $patron = '%'.addcslashes($buscar, '%_\\').'%';

                $consulta->where(function ($q) use ($patron) {
                    $q->where('name', 'like', $patron)->orWhere('email', 'like', $patron);
                });
            })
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

    /**
     * Si la contraseña viene vacía, se conserva la actual.
     */
    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $datos = $request->validated();

        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        $user->update($datos);

        return redirect()->route('usuarios.index')->with('ok', 'Usuario actualizado.');
    }

    /**
     * Borrado lógico. Nadie puede eliminarse a sí mismo, igual que en el Proyecto 1.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['usuario' => 'No puedes eliminar tu propio usuario.']);
        }

        $user->delete();

        return redirect()->route('usuarios.index')->with('ok', 'Usuario eliminado.');
    }
}
