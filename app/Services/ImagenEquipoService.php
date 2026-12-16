<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\EquipmentImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class ImagenEquipoService
{
    private const MAX_FOTOS = 5;
    private const DISCO = 'local';
    private const CARPETA = 'equipos';

    /**
     * Guarda la foto fuera del directorio público, con un nombre generado.
     */
    public function guardar(Equipment $equipo, UploadedFile $archivo): void
    {
        if ($equipo->images()->count() >= self::MAX_FOTOS) {
            throw ValidationException::withMessages([
                'imagen' => 'El equipo ya tiene el máximo de 5 fotos.',
            ]);
        }

        $extension = strtolower($archivo->guessExtension() ?? 'jpg');
        $nombre = 'equipo_'.$equipo->id.'_'.bin2hex(random_bytes(12)).'.'.$extension;

        $ruta = Storage::disk(self::DISCO)->putFileAs(self::CARPETA, $archivo, $nombre);

        $equipo->images()->create(['path' => $ruta]);
    }

    /**
     * Respuesta con la foto, solo para usuarios autenticados.
     */
    public function respuesta(EquipmentImage $imagen): Response
    {
        return Storage::disk(self::DISCO)->response($imagen->path, null, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Borra la foto del disco y de la base de datos.
     */
    public function eliminar(EquipmentImage $imagen): void
    {
        Storage::disk(self::DISCO)->delete($imagen->path);
        $imagen->delete();
    }
}
