<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private AuthService $auth)
    {
    }

    /**
     * Muestra el formulario de inicio de sesión.
     */
    public function mostrarLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Valida las credenciales y, si son correctas, inicia la sesión.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $resultado = $this->auth->intentar($datos['email'], $datos['password']);

        if ($resultado['estado'] !== 'ok') {
            return back()
                ->withErrors(['email' => $this->auth->mensajeFallo($resultado['estado'])])
                ->onlyInput('email');
        }

        Auth::login($resultado['usuario']);
        $request->session()->regenerate();

        if ($request->boolean('recordarme')) {
            $this->auth->recordar($resultado['usuario']);
        }

        return redirect()->intended(route('inicio'));
    }

    /**
     * Cierra la sesión, borra "Recordarme" y regenera el token CSRF.
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->auth->olvidarRecordarme($request);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
