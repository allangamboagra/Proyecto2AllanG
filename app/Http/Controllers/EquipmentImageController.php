<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class EquipmentImageController extends Controller
{
    private const MAX_FOTOS = 5;
    private const DISCO = 'local';
    private const CARPETA = 'equipos';

    /**
     * Guarda una foto del equipo fuera del directorio público.
     */
    public function store(Request $request, Equipment $equipment): RedirectResponse
    {
        if ($equipment->images()->count() >= self::MAX_FOTOS) {
            return back()->withErrors(['imagen' => 'El equipo ya tiene el máximo de 5 fotos.']);
        }

        $request->validate([
            'imagen' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'imagen.required' => 'Selecciona una foto.',
            'imagen.mimes' => 'La foto debe ser JPG, PNG o WEBP.',
            'imagen.max' => 'La foto no puede pesar más de 2 MB.',
        ]);

        $archivo = $request->file('imagen');
        $extension = strtolower($archivo->guessExtension() ?? 'jpg');
        $nombre = 'equipo_'.$equipment->id.'_'.bin2hex(random_bytes(12)).'.'.$extension;

        $ruta = Storage::disk(self::DISCO)->putFileAs(self::CARPETA, $archivo, $nombre);

        $equipment->images()->create(['path' => $ruta]);

        return back()->with('ok', 'Foto subida.');
    }

    /**
     * Sirve la foto solo a usuarios autenticados.
     */
    public function show(EquipmentImage $image): Response
    {
        return Storage::disk(self::DISCO)->response($image->path, null, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Borra la foto del disco y de la base.
     */
    public function destroy(EquipmentImage $image): RedirectResponse
    {
        Storage::disk(self::DISCO)->delete($image->path);
        $image->delete();

        return back()->with('ok', 'Foto eliminada.');
    }
}
