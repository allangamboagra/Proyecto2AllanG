<?php

namespace App\Services;

use App\Models\AuthToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public const BLOQUEO_INTENTOS = 10;
    public const BLOQUEO_MINUTOS = 15;
    public const RECORDARME_DIAS = 14;
    public const COOKIE_RECORDARME = 'sigel_remember';

    /**
     * Intenta iniciar sesión y devuelve el estado del intento.
     *
     * Estados: 'ok', 'invalida', 'bloqueada' o 'inactiva'.
     * La fila del usuario se bloquea con FOR UPDATE para que dos
     * intentos simultáneos no pasen el límite de intentos fallidos.
     *
     * @return array{estado: string, usuario: ?User}
     */
    public function intentar(string $correo, string $password): array
    {
        return DB::transaction(function () use ($correo, $password) {
            $usuario = User::where('email', $correo)->lockForUpdate()->first();

            if ($usuario === null) {
                return ['estado' => 'invalida', 'usuario' => null];
            }

            if ($usuario->locked_until !== null && $usuario->locked_until->isFuture()) {
                return ['estado' => 'bloqueada', 'usuario' => null];
            }

            if (! $usuario->active) {
                return ['estado' => 'inactiva', 'usuario' => null];
            }

            if (! Hash::check($password, $usuario->password)) {
                $usuario->failed_attempts++;

                if ($usuario->failed_attempts >= self::BLOQUEO_INTENTOS) {
                    $usuario->locked_until = now()->addMinutes(self::BLOQUEO_MINUTOS);
                    $usuario->failed_attempts = 0;
                }

                $usuario->save();

                return ['estado' => 'invalida', 'usuario' => null];
            }

            $usuario->forceFill([
                'failed_attempts' => 0,
                'locked_until' => null,
            ])->save();

            return ['estado' => 'ok', 'usuario' => $usuario];
        });
    }

    /**
     * Crea un token de "Recordarme" y lo guarda en la cookie.
     *
     * La cookie tiene la forma selector:validador. En la base solo se
     * guarda el SHA-256 del validador, nunca el validador en claro.
     */
    public function recordar(User $usuario): void
    {
        $selector = bin2hex(random_bytes(12));
        $validador = bin2hex(random_bytes(32));

        AuthToken::create([
            'user_id' => $usuario->id,
            'selector' => $selector,
            'validator_hash' => hash('sha256', $validador),
            'expires_at' => now()->addDays(self::RECORDARME_DIAS),
        ]);

        Cookie::queue(
            self::COOKIE_RECORDARME,
            $selector.':'.$validador,
            self::RECORDARME_DIAS * 24 * 60,
            '/',
            null,
            request()->isSecure(),
            true,
            false,
            'Lax'
        );
    }

    /**
     * Restaura la sesión a partir de la cookie de "Recordarme".
     *
     * El token se borra al usarse y se crea uno nuevo (rotación),
     * así un token robado deja de servir después de un uso.
     */
    public function restaurarRecordarme(Request $request): void
    {
        $valor = $request->cookie(self::COOKIE_RECORDARME);

        if (! is_string($valor) || ! str_contains($valor, ':')) {
            return;
        }

        [$selector, $validador] = explode(':', $valor, 2);

        $token = AuthToken::where('selector', $selector)->first();

        if ($token === null) {
            $this->olvidarCookie();

            return;
        }

        $token->delete();

        $usuario = $token->user;

        $valido = $token->expires_at->isFuture()
            && hash_equals($token->validator_hash, hash('sha256', $validador))
            && $usuario !== null
            && $usuario->active;

        if (! $valido) {
            $this->olvidarCookie();

            return;
        }

        Auth::login($usuario);
        $this->recordar($usuario);
    }

    /**
     * Borra el token de "Recordarme" de la base y la cookie del navegador.
     */
    public function olvidarRecordarme(Request $request): void
    {
        $valor = $request->cookie(self::COOKIE_RECORDARME);

        if (is_string($valor) && str_contains($valor, ':')) {
            [$selector] = explode(':', $valor, 2);
            AuthToken::where('selector', $selector)->delete();
        }

        $this->olvidarCookie();
    }

    private function olvidarCookie(): void
    {
        Cookie::queue(Cookie::forget(self::COOKIE_RECORDARME));
    }

    /**
     * Mensaje para mostrar cuando el inicio de sesión falla.
     */
    public function mensajeFallo(string $estado): string
    {
        return match ($estado) {
            'bloqueada' => 'La cuenta está bloqueada temporalmente por demasiados intentos fallidos. Intente más tarde.',
            'inactiva' => 'La cuenta está inactiva.',
            default => 'Correo o contraseña incorrectos.',
        };
    }
}
