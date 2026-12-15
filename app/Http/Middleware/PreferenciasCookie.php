<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lee la preferencia de filas por página desde la cookie y la valida contra una lista blanca.
 *
 * Si la URL trae ?por_pagina= con un valor válido, también guarda la cookie.
 * Un valor fuera de la lista se ignora: no cambia la cookie ni rompe la página.
 */
class PreferenciasCookie
{
    public const COOKIE = 'sigel_preferencias';
    public const OPCIONES_POR_PAGINA = [5, 10, 25, 50];
    public const POR_PAGINA_DEFAULT = 10;

    private const ATRIBUTO = 'preferencia_por_pagina';

    public function handle(Request $request, Closure $next): Response
    {
        $porPagina = $this->validar($request->query('por_pagina'))
            ?? $this->validar($request->cookie(self::COOKIE))
            ?? self::POR_PAGINA_DEFAULT;

        $request->attributes->set(self::ATRIBUTO, $porPagina);

        if (($valorUrl = $this->validar($request->query('por_pagina'))) !== null) {
            Cookie::queue(cookie(
                self::COOKIE,
                (string) $valorUrl,
                60 * 24 * 30,
                '/',
                null,
                $request->secure(),
                true,
                false,
                'lax',
            ));
        }

        return $next($request);
    }

    /**
     * Cantidad de filas por página ya validada para la petición actual.
     */
    public static function porPagina(Request $request): int
    {
        return $request->attributes->get(self::ATRIBUTO, self::POR_PAGINA_DEFAULT);
    }

    /**
     * Devuelve el valor como entero solo si está en la lista blanca; si no, null.
     */
    private function validar(mixed $valor): ?int
    {
        if (! is_string($valor) && ! is_int($valor)) {
            return null;
        }

        $texto = (string) $valor;

        if (! ctype_digit($texto)) {
            return null;
        }

        $numero = (int) $texto;

        return in_array($numero, self::OPCIONES_POR_PAGINA, true) ? $numero : null;
    }
}
