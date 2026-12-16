<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImagenEquipoRequest;
use App\Models\Equipment;
use App\Models\EquipmentImage;
use App\Services\ImagenEquipoService;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class EquipmentImageController extends Controller
{
    /**
     * Guarda una foto del equipo fuera del directorio público.
     */
    public function store(ImagenEquipoRequest $request, Equipment $equipment, ImagenEquipoService $imagenes): RedirectResponse
    {
        $imagenes->guardar($equipment, $request->file('imagen'));

        return back()->with('ok', 'Foto subida.');
    }

    /**
     * Sirve la foto solo a usuarios autenticados.
     */
    public function show(EquipmentImage $image, ImagenEquipoService $imagenes): Response
    {
        return $imagenes->respuesta($image);
    }

    /**
     * Borra la foto del disco y de la base.
     */
    public function destroy(EquipmentImage $image, ImagenEquipoService $imagenes): RedirectResponse
    {
        $imagenes->eliminar($image);

        return back()->with('ok', 'Foto eliminada.');
    }
}
