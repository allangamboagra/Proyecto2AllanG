<?php

namespace App\Services;

use Illuminate\Support\Carbon;

class FechaService
{
    /**
     * Convierte un texto Y-m-d en fecha. Devuelve null si está vacío o no es una fecha real.
     */
    public static function valida(mixed $valor): ?Carbon
    {
        if (! is_string($valor) || $valor === '') {
            return null;
        }

        try {
            $fecha = Carbon::createFromFormat('!Y-m-d', $valor);
        } catch (\Throwable) {
            return null;
        }

        return ($fecha !== false && $fecha->format('Y-m-d') === $valor) ? $fecha : null;
    }
}
