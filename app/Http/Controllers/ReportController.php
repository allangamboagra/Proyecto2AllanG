<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ReporteService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private ReporteService $reportes)
    {
    }

    /**
     * Reporte en pantalla: filtrado, paginado e imprimible.
     */
    public function index(Request $request): View
    {
        $reporte = $this->reportes->reporte($request->query('reporte'));
        [$desde, $hasta] = $this->reportes->rango($request->query('desde'), $request->query('hasta'));
        $usuarioId = $request->integer('usuario_id') ?: null;

        $resultado = $this->reportes->resultados($reporte, $desde, $hasta, $usuarioId);

        return view('reportes.index', [
            'reportes' => ReporteService::REPORTES,
            'reporte' => $reporte,
            'columnas' => $resultado['columnas'],
            'resultados' => $resultado['paginador'],
            'desde' => $desde->toDateString(),
            'hasta' => $hasta->toDateString(),
            'usuarioId' => $usuarioId,
            'usuarios' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Exporta el reporte a CSV.
     */
    public function csv(Request $request): StreamedResponse
    {
        $reporte = $this->reportes->reporte($request->query('reporte'));
        [$desde, $hasta] = $this->reportes->rango($request->query('desde'), $request->query('hasta'));

        return $this->reportes->csv($reporte, $desde, $hasta, $request->integer('usuario_id') ?: null);
    }
}
