<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Validation\ValidationException;

class UsuarioService
{
    /**
     * Actualiza el usuario. Si la contraseña viene vacía, conserva la actual.
     */
    public function actualizar(User $usuario, array $datos): void
    {
        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        $usuario->update($datos);
    }

    /**
     * Borrado lógico. Nadie puede eliminarse a sí mismo.
     */
    public function eliminar(User $usuario, ?int $idActual): void
    {
        if ($usuario->id === $idActual) {
            throw ValidationException::withMessages([
                'usuario' => 'No puedes eliminar tu propio usuario.',
            ]);
        }

        $usuario->delete();
    }
}
