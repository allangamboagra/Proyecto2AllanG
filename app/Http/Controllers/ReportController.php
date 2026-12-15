<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private const REPORTES = [
        'uso' => 'Dispositivos de mayor uso',
        'usuario' => 'Dispositivos reservados por usuario',
    ];

    /**
     * Reporte en pantalla: filtrado, paginado e imprimible.
     */
    public function index(Request $request): View
    {
        $reporte = $this->reporte($request);
        $consulta = $this->consulta($reporte, $request);

        $resultados = $consulta['query']
            ->paginate(10)
            ->withQueryString()
            ->through($consulta['fila']);

        return view('reportes.index', [
            'reportes' => self::REPORTES,
            'reporte' => $reporte,
            'columnas' => $consulta['columnas'],
            'resultados' => $resultados,
            'desde' => $consulta['desde'],
            'hasta' => $consulta['hasta'],
            'usuarioId' => $consulta['usuarioId'],
            'usuarios' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Exporta el reporte completo (sin paginar) a CSV con BOM UTF-8.
     */
    public function csv(Request $request): StreamedResponse
    {
        $reporte = $this->reporte($request);
        $consulta = $this->consulta($reporte, $request);
        $filas = $consulta['query']->get()->map($consulta['fila'])->all();
        $columnas = $consulta['columnas'];

        return response()->streamDownload(function () use ($columnas, $filas) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF");
            fputcsv($salida, $columnas);

            foreach ($filas as $fila) {
                fputcsv($salida, $fila);
            }

            fclose($salida);
        }, $reporte.'_'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function reporte(Request $request): string
    {
        $reporte = (string) $request->query('reporte', 'uso');

        return array_key_exists($reporte, self::REPORTES) ? $reporte : 'uso';
    }

    /**
     * Arma la consulta, las columnas y cómo se convierte cada fila para el reporte elegido.
     */
    private function consulta(string $reporte, Request $request): array
    {
        [$desde, $hasta] = $this->fechas($request);
        $inicio = $desde->toDateString();
        $fin = $hasta->toDateString();
        $usuarioId = $request->query('usuario_id') ? (int) $request->query('usuario_id') : null;

        $base = [
            'desde' => $inicio,
            'hasta' => $fin,
            'usuarioId' => $usuarioId,
        ];

        return match ($reporte) {
            'uso' => $base + [
                'query' => DB::table('loan_items as li')
                    ->join('loans as l', 'l.id', '=', 'li.loan_id')
                    ->join('equipment as e', 'e.id', '=', 'li.equipment_id')
                    ->whereNull('e.deleted_at')
                    ->whereBetween('l.start_date', [$inicio, $fin])
                    ->selectRaw('e.code, e.name, COUNT(*) as total')
                    ->groupBy('e.id', 'e.code', 'e.name')
                    ->orderByDesc('total')
                    ->orderBy('e.code'),
                'columnas' => ['Código', 'Nombre', 'Solicitudes'],
                'fila' => fn ($r) => [$r->code, $r->name, $r->total],
            ],
            'usuario' => $base + [
                'query' => DB::table('loan_items as li')
                    ->join('loans as l', 'l.id', '=', 'li.loan_id')
                    ->join('users as u', 'u.id', '=', 'l.user_id')
                    ->join('equipment as e', 'e.id', '=', 'li.equipment_id')
                    ->whereBetween('l.start_date', [$inicio, $fin])
                    ->when($usuarioId, fn ($q) => $q->where('l.user_id', $usuarioId))
                    ->select('u.name as usuario', 'e.code', 'e.name as equipo', 'l.start_date', 'l.end_date', 'l.status')
                    ->orderBy('u.name')
                    ->orderBy('l.start_date')
                    ->orderBy('e.code'),
                'columnas' => ['Usuario', 'Código', 'Equipo', 'Fecha de inicio', 'Fecha de fin', 'Estado'],
                'fila' => fn ($r) => [
                    $r->usuario,
                    $r->code,
                    $r->equipo,
                    $r->start_date,
                    $r->end_date,
                    ucfirst($r->status),
                ],
            ],
        };
    }

    /**
     * Fechas del filtro. Si no vienen o son inválidas, usa el mes actual.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function fechas(Request $request): array
    {
        $hoy = Carbon::today();
        $desde = $this->fechaValida($request->query('desde')) ?? $hoy->copy()->startOfMonth();
        $hasta = $this->fechaValida($request->query('hasta')) ?? $hoy->copy();

        if ($hasta->lt($desde)) {
            [$desde, $hasta] = [$hasta, $desde];
        }

        return [$desde, $hasta];
    }

    /**
     * Convierte Y-m-d en fecha; devuelve null si está vacía o no es una fecha real.
     */
    private function fechaValida(mixed $valor): ?Carbon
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
