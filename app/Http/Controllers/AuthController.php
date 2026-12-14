<?php

namespace App\Http\Controllers;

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
    public function login(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Escriba el correo y la contraseña.',
            'email.email' => 'Escriba un correo válido.',
            'password.required' => 'Escriba el correo y la contraseña.',
        ]);

        $resultado = $this->auth->intentar($datos['email'], $datos['password']);

        if ($resultado['estado'] !== 'ok') {
            $mensaje = match ($resultado['estado']) {
                'bloqueada' => 'La cuenta está bloqueada temporalmente por demasiados intentos fallidos. Intente más tarde.',
                'inactiva' => 'La cuenta está inactiva.',
                default => 'Correo o contraseña incorrectos.',
            };

            return back()->withErrors(['email' => $mensaje])->onlyInput('email');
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
