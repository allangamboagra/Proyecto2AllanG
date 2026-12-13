<?php

namespace App\Http\Middleware;

use App\Services\AuthService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RestoreRememberedLogin
{
    public function __construct(private AuthService $auth)
    {
    }

    /**
     * Si no hay sesión activa pero existe la cookie de "Recordarme",
     * intenta restaurar la sesión antes de procesar la petición.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check() && $request->cookie(AuthService::COOKIE_RECORDARME)) {
            $this->auth->restaurarRecordarme($request);
        }

        return $next($request);
    }
}
