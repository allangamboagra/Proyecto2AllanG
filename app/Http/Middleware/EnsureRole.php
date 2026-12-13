<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Permite la petición solo si el usuario tiene alguno de los roles indicados.
     * Uso en rutas: ->middleware('rol:admin') o ->middleware('rol:admin,operador').
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();

        if ($usuario === null || ! in_array($usuario->role?->name, $roles, true)) {
            abort(403);
        }

        return $next($request);
    }
}
