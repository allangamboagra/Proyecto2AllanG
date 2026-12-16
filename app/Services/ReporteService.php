<?php

namespace App\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteService
{
    public const REPORTES = [
        'uso' => 'Dispositivos de mayor uso',
        'usuario' => 'Dispositivos reservados por usuario',
    ];

    private const FILAS_POR_PAGINA = 10;

    /**
     * Clave del reporte pedido. Si no existe, usa el de mayor uso.
     */
    public function reporte(mixed $valor): string
    {
        $clave = is_string($valor) ? $valor : '';

        return array_key_exists($clave, self::REPORTES) ? $clave : 'uso';
    }

    /**
     * Rango de fechas del filtro. Si faltan o son inválidas usa el mes actual, y si están invertidas las corrige.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    public function rango(mixed $desde, mixed $hasta): array
    {
        $hoy = Carbon::today();
        $inicio = FechaService::valida($desde) ?? $hoy->copy()->startOfMonth();
        $fin = FechaService::valida($hasta) ?? $hoy->copy();

        if ($fin->lt($inicio)) {
            [$inicio, $fin] = [$fin, $inicio];
        }

        return [$inicio, $fin];
    }

    /**
     * Resultados paginados del reporte y sus columnas.
     *
     * @return array{columnas: array<int, string>, paginador: LengthAwarePaginator}
     */
    public function resultados(string $reporte, Carbon $desde, Carbon $hasta, ?int $usuarioId): array
    {
        $consulta = $this->consulta($reporte, $desde, $hasta, $usuarioId);

        return [
            'columnas' => $consulta['columnas'],
            'paginador' => $consulta['query']
                ->paginate(self::FILAS_POR_PAGINA)
                ->withQueryString()
                ->through($consulta['fila']),
        ];
    }

    /**
     * Exporta el reporte completo, sin paginar, a CSV con BOM UTF-8.
     */
    public function csv(string $reporte, Carbon $desde, Carbon $hasta, ?int $usuarioId): StreamedResponse
    {
        $consulta = $this->consulta($reporte, $desde, $hasta, $usuarioId);
        $columnas = $consulta['columnas'];
        $filas = $consulta['query']->get()->map($consulta['fila'])->all();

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

    /**
     * Consulta, columnas y forma de cada fila para el reporte elegido.
     */
    private function consulta(string $reporte, Carbon $desde, Carbon $hasta, ?int $usuarioId): array
    {
        $inicio = $desde->toDateString();
        $fin = $hasta->toDateString();

        return match ($reporte) {
            'usuario' => [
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
                'fila' => fn ($r) => [$r->usuario, $r->code, $r->equipo, $r->start_date, $r->end_date, ucfirst($r->status)],
            ],
            default => [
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
        };
    }
}
