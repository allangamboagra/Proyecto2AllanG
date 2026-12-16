<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanService
{
    /**
     * Transiciones permitidas: estado destino => estados de origen.
     * Es el único lugar donde se definen (enunciado, 6.2).
     */
    public const TRANSICIONES = [
        Loan::APROBADO => [Loan::SOLICITADO],
        Loan::ENTREGADO => [Loan::APROBADO],
        Loan::DEVUELTO => [Loan::ENTREGADO],
        Loan::CANCELADO => [Loan::SOLICITADO, Loan::APROBADO],
    ];

    /**
     * Estados que todavía ocupan el equipo para el traslape de fechas.
     */
    public const ESTADOS_ACTIVOS = [Loan::SOLICITADO, Loan::APROBADO, Loan::ENTREGADO];

    /**
     * Crea una solicitud de préstamo con uno o más equipos.
     *
     * @param  list<int>  $equipoIds
     */
    public function crear(User $usuario, array $equipoIds, string $inicio, string $fin): Loan
    {
        $fechaInicio = $this->parsearFecha($inicio, 'inicio');
        $fechaFin = $this->parsearFecha($fin, 'fin');

        if ($fechaFin->lt($fechaInicio)) {
            throw ValidationException::withMessages([
                'fin' => 'La fecha de fin no puede ser anterior a la de inicio.',
            ]);
        }

        $hoy = Carbon::today();
        $maxAnticipacion = (int) (Setting::find('anticipacion_max_dias')?->value ?? 30);

        if ($fechaInicio->lt($hoy)) {
            throw ValidationException::withMessages([
                'inicio' => 'La fecha de inicio no puede estar en el pasado.',
            ]);
        }

        if ($fechaInicio->gt($hoy->copy()->addDays($maxAnticipacion))) {
            throw ValidationException::withMessages([
                'inicio' => "La reserva no puede hacerse con más de {$maxAnticipacion} días de anticipación.",
            ]);
        }

        $duracion = (int) $fechaInicio->diffInDays($fechaFin);

        $equipoIds = array_values(array_unique(array_map('intval', $equipoIds)));

        return DB::transaction(function () use ($usuario, $equipoIds, $fechaInicio, $fechaFin, $duracion) {
            // Bloquea los equipos para que dos solicitudes simultáneas no reserven lo mismo.
            $equipos = Equipment::with('category')->whereIn('id', $equipoIds)->lockForUpdate()->get();

            if ($equipos->count() !== count($equipoIds)) {
                throw ValidationException::withMessages([
                    'equipos' => 'Uno o más equipos seleccionados no existen.',
                ]);
            }

            foreach ($equipos as $equipo) {
                if ($equipo->status !== Equipment::DISPONIBLE) {
                    throw ValidationException::withMessages([
                        'equipos' => "El equipo {$equipo->code} no está disponible.",
                    ]);
                }

                $maxDias = (int) $equipo->category->max_loan_days;

                if ($duracion > $maxDias) {
                    throw ValidationException::withMessages([
                        'fin' => "La duración supera el máximo de {$maxDias} días para {$equipo->code}.",
                    ]);
                }

                if ($this->tieneTraslape($equipo->id, $fechaInicio, $fechaFin)) {
                    throw ValidationException::withMessages([
                        'equipos' => "El equipo {$equipo->code} ya está reservado en esas fechas.",
                    ]);
                }
            }

            $prestamo = Loan::create([
                'user_id' => $usuario->id,
                'status' => Loan::SOLICITADO,
                'start_date' => $fechaInicio->toDateString(),
                'end_date' => $fechaFin->toDateString(),
            ]);

            $prestamo->equipment()->attach($equipoIds);

            return $prestamo;
        });
    }

    /**
     * Cambia el estado de un préstamo si la transición está permitida.
     *
     * Cancelar borra el préstamo (igual que en el Proyecto 1). Devolver
     * guarda la fecha de devolución en cada equipo del préstamo.
     */
    public function cambiarEstado(Loan $prestamo, string $nuevoEstado, ?User $operador = null): void
    {
        $origenes = self::TRANSICIONES[$nuevoEstado] ?? null;

        if ($origenes === null) {
            throw ValidationException::withMessages(['estado' => 'Estado no válido.']);
        }

        DB::transaction(function () use ($prestamo, $nuevoEstado, $origenes, $operador) {
            $actual = Loan::whereKey($prestamo->id)->lockForUpdate()->firstOrFail();

            if (! in_array($actual->status, $origenes, true)) {
                throw ValidationException::withMessages([
                    'estado' => "No se puede pasar de {$actual->status} a {$nuevoEstado}.",
                ]);
            }

            if ($nuevoEstado === Loan::CANCELADO) {
                $actual->delete();

                return;
            }

            $datos = ['status' => $nuevoEstado];

            if ($operador !== null) {
                $datos['operator_id'] = $operador->id;
            }

            $filas = Loan::whereKey($actual->id)
                ->whereIn('status', $origenes)
                ->update($datos);

            if ($filas !== 1) {
                throw ValidationException::withMessages([
                    'estado' => 'El préstamo cambió mientras lo editabas. Vuelve a intentarlo.',
                ]);
            }

            if ($nuevoEstado === Loan::DEVUELTO) {
                DB::table('loan_items')
                    ->where('loan_id', $actual->id)
                    ->update(['return_date' => now()->toDateString()]);
            }
        });
    }

    /**
     * Indica si el equipo tiene solicitudes o préstamos activos. Impide su eliminación.
     */
    public function equipoTienePrestamosActivos(Equipment $equipo): bool
    {
        return DB::table('loan_items')
            ->join('loans', 'loans.id', '=', 'loan_items.loan_id')
            ->where('loan_items.equipment_id', $equipo->id)
            ->whereIn('loans.status', self::ESTADOS_ACTIVOS)
            ->exists();
    }

    /**
     * Datos del formulario de solicitud: equipos disponibles, fechas permitidas y selección precargada.
     *
     * @return array{equipos: mixed, seleccion: list<int>, inicio: ?string, minimo: string, maximo: string}
     */
    public function datosFormulario(mixed $equipo, mixed $inicio): array
    {
        $hoy = Carbon::today();
        $idEquipo = is_numeric($equipo) ? (int) $equipo : 0;
        $maxAnticipacion = Setting::anticipacion();

        return [
            'equipos' => Equipment::with('category')
                ->where('status', Equipment::DISPONIBLE)
                ->orderBy('code')
                ->get(),
            'seleccion' => $idEquipo > 0 ? [$idEquipo] : [],
            'inicio' => FechaService::valida($inicio)?->toDateString(),
            'minimo' => $hoy->toDateString(),
            'maximo' => $hoy->copy()->addDays($maxAnticipacion)->toDateString(),
        ];
    }

    /**
     * Estados a los que puede pasar un préstamo desde su estado actual.
     *
     * @return list<string>
     */
    public function siguientesEstados(Loan $prestamo): array
    {
        return array_keys(array_filter(
            self::TRANSICIONES,
            fn (array $origenes) => in_array($prestamo->status, $origenes, true),
        ));
    }

    /**
     * Indica si el equipo ya tiene un préstamo activo que se cruza con las fechas.
     *
     * Dos rangos se cruzan cuando el inicio de uno es anterior al fin del otro
     * y el fin de uno es posterior al inicio del otro.
     */
    private function tieneTraslape(int $equipoId, Carbon $inicio, Carbon $fin): bool
    {
        return DB::table('loan_items')
            ->join('loans', 'loans.id', '=', 'loan_items.loan_id')
            ->where('loan_items.equipment_id', $equipoId)
            ->whereIn('loans.status', self::ESTADOS_ACTIVOS)
            ->where('loans.start_date', '<', $fin->toDateString())
            ->where('loans.end_date', '>', $inicio->toDateString())
            ->exists();
    }

    /**
     * Convierte una fecha Y-m-d y rechaza fechas inexistentes como 2026-02-30.
     */
    private function parsearFecha(string $valor, string $campo): Carbon
    {
        $fecha = Carbon::createFromFormat('!Y-m-d', $valor);

        if ($fecha === false || $fecha->format('Y-m-d') !== $valor) {
            throw ValidationException::withMessages([
                $campo => 'La fecha no es válida.',
            ]);
        }

        return $fecha;
    }
}
