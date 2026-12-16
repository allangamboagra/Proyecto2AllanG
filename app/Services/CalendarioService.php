<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CalendarioService
{
    public const LIBRE = 'libre';
    public const OCUPADO = 'ocupado';
    public const NO_DISPONIBLE = 'no_disponible';
    public const FUERA_DE_RANGO = 'fuera_de_rango';

    private const ETIQUETAS_DIA = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];

    /**
     * Arma la semana (lunes a domingo) y la matriz de disponibilidad de cada equipo.
     *
     * Un día está ocupado si cae dentro de las fechas de un préstamo activo
     * (solicitado, aprobado o entregado), con las mismas fechas que guarda LoanService.
     *
     * @return array{dias: list<array{fecha: string, etiqueta: string, reservable: bool}>, filas: list<array{equipo: Equipment, celdas: list<array{fecha: string, estado: string}>}>}
     */
    public function semana(Carbon $cualquierDia, ?int $categoriaId = null): array
    {
        $lunes = $cualquierDia->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
        $domingo = $lunes->copy()->addDays(6);

        $hoy = Carbon::today();
        $maxAnticipacion = Setting::anticipacion();
        $ultimoDiaReservable = $hoy->copy()->addDays($maxAnticipacion);

        $dias = [];
        for ($i = 0; $i < 7; $i++) {
            $dia = $lunes->copy()->addDays($i);
            $dias[] = [
                'fecha' => $dia->toDateString(),
                'etiqueta' => self::ETIQUETAS_DIA[$i].' '.$dia->format('d/m'),
                'reservable' => $dia->gte($hoy) && $dia->lte($ultimoDiaReservable),
            ];
        }

        $ocupados = $this->diasOcupados($lunes, $domingo);

        $equipos = Equipment::with('category')
            ->when($categoriaId, fn ($consulta) => $consulta->where('category_id', $categoriaId))
            ->orderBy('code')
            ->get();

        $filas = $equipos->map(fn (Equipment $equipo) => [
            'equipo' => $equipo,
            'celdas' => array_map(fn (array $dia) => [
                'fecha' => $dia['fecha'],
                'estado' => $this->estadoCelda($equipo, $dia, $ocupados),
            ], $dias),
        ])->all();

        return ['dias' => $dias, 'filas' => $filas];
    }

    /**
     * Datos de la semana pedida: su lunes y la matriz de disponibilidad.
     *
     * @return array{semana: Carbon, calendario: array}
     */
    public function datosSemana(mixed $semanaPedida, ?int $categoriaId): array
    {
        $dia = FechaService::valida($semanaPedida) ?? Carbon::today();

        return [
            'semana' => $dia->copy()->startOfWeek(Carbon::MONDAY),
            'calendario' => $this->semana($dia, $categoriaId),
        ];
    }

    /**
     * Devuelve los días ocupados por equipo dentro de la semana: [equipo_id][Y-m-d] => true.
     */
    private function diasOcupados(Carbon $lunes, Carbon $domingo): array
    {
        $ocupados = [];

        $registros = DB::table('loan_items')
            ->join('loans', 'loans.id', '=', 'loan_items.loan_id')
            ->whereIn('loans.status', LoanService::ESTADOS_ACTIVOS)
            ->where('loans.start_date', '<=', $domingo->toDateString())
            ->where('loans.end_date', '>=', $lunes->toDateString())
            ->get(['loan_items.equipment_id', 'loans.start_date', 'loans.end_date']);

        foreach ($registros as $registro) {
            $inicio = Carbon::parse($registro->start_date)->max($lunes);
            $fin = Carbon::parse($registro->end_date)->min($domingo);

            for ($dia = $inicio->copy(); $dia->lte($fin); $dia->addDay()) {
                $ocupados[$registro->equipment_id][$dia->toDateString()] = true;
            }
        }

        return $ocupados;
    }

    /**
     * @param  array{fecha: string, etiqueta: string, reservable: bool}  $dia
     */
    private function estadoCelda(Equipment $equipo, array $dia, array $ocupados): string
    {
        if ($equipo->status !== Equipment::DISPONIBLE) {
            return self::NO_DISPONIBLE;
        }

        if (isset($ocupados[$equipo->id][$dia['fecha']])) {
            return self::OCUPADO;
        }

        return $dia['reservable'] ? self::LIBRE : self::FUERA_DE_RANGO;
    }
}
