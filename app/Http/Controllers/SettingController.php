<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConfiguracionRequest;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('configuracion.edit', ['dias' => Setting::anticipacion()]);
    }

    public function update(ConfiguracionRequest $request): RedirectResponse
    {
        Setting::guardarAnticipacion((int) $request->validated()['dias_anticipacion']);

        return redirect()->route('configuracion.edit')->with('ok', 'Configuración guardada.');
    }
}
