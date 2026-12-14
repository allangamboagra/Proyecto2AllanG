<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit(): View
    {
        $dias = (int) (Setting::find('anticipacion_max_dias')?->value ?? 30);

        return view('configuracion.edit', compact('dias'));
    }

    public function update(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'dias_anticipacion' => ['required', 'integer', 'min:0', 'max:365'],
        ], [
            'dias_anticipacion.required' => 'Indica los días de anticipación.',
            'dias_anticipacion.max' => 'El máximo permitido es 365 días.',
        ]);

        Setting::updateOrCreate(
            ['key' => 'anticipacion_max_dias'],
            ['value' => (string) $datos['dias_anticipacion']],
        );

        return redirect()->route('configuracion.edit')->with('ok', 'Configuración guardada.');
    }
}
