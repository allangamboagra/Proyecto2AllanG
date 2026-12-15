<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Setting;
use App\Services\LoanService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class LoanController extends Controller
{
    private const ESTADOS = [
        Loan::SOLICITADO,
        Loan::APROBADO,
        Loan::ENTREGADO,
        Loan::DEVUELTO,
        Loan::CANCELADO,
    ];

    public function __construct(private LoanService $prestamos)
    {
    }

    /**
     * Lista los préstamos, con filtro por estado y paginación.
     */
    public function index(Request $request): View
    {
        $estado = $request->query('estado');

        $prestamos = Loan::with(['user', 'equipment'])
            ->when(in_array($estado, self::ESTADOS, true), fn ($consulta) => $consulta->where('status', $estado))
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('prestamos.index', [
            'prestamos' => $prestamos,
            'estado' => $estado,
            'estados' => self::ESTADOS,
        ]);
    }

    /**
     * Formulario de solicitud: solo muestra equipos disponibles.
     */
    public function create(Request $request): View
    {
        $hoy = Carbon::today();
        $equipoPreseleccionado = $request->integer('equipo') ?: null;
        $inicioValido = $this->fechaValida($request->query('inicio'))?->toDateString();

        $maxAnticipacion = (int) (Setting::find('anticipacion_max_dias')?->value ?? 30);

        return view('prestamos.create', [
            'equipos' => Equipment::with('category')
                ->where('status', Equipment::DISPONIBLE)
                ->orderBy('code')
                ->get(),
            'seleccion' => $equipoPreseleccionado ? [$equipoPreseleccionado] : [],
            'inicio' => $inicioValido,
            'minimo' => $hoy->toDateString(),
            'maximo' => $hoy->copy()->addDays($maxAnticipacion)->toDateString(),
        ]);
    }

    /**
     * Registra la solicitud. Las reglas de fechas y traslape están en LoanService.
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'equipos' => ['required', 'array', 'min:1'],
            'equipos.*' => ['integer', 'exists:equipment,id'],
            'inicio' => ['required', 'date_format:Y-m-d'],
            'fin' => ['required', 'date_format:Y-m-d'],
        ], [
            'equipos.required' => 'Selecciona al menos un equipo.',
            'equipos.min' => 'Selecciona al menos un equipo.',
            'inicio.required' => 'La fecha de inicio es obligatoria.',
            'inicio.date_format' => 'La fecha de inicio no es válida.',
            'fin.required' => 'La fecha de fin es obligatoria.',
            'fin.date_format' => 'La fecha de fin no es válida.',
        ]);

        $prestamo = $this->prestamos->crear(
            $request->user(),
            $datos['equipos'],
            $datos['inicio'],
            $datos['fin'],
        );

        return redirect()->route('prestamos.show', $prestamo)->with('ok', 'Solicitud registrada.');
    }

    /**
     * Muestra el detalle del préstamo y las acciones permitidas para su estado.
     */
    public function show(Loan $loan): View
    {
        $loan->load(['user', 'operator', 'equipment.category']);

        $siguientes = array_keys(array_filter(
            LoanService::TRANSICIONES,
            fn (array $origenes) => in_array($loan->status, $origenes, true),
        ));

        return view('prestamos.show', compact('loan', 'siguientes'));
    }

    /**
     * Cambia el estado del préstamo. La validación de la transición está en LoanService.
     */
    public function cambiarEstado(Request $request, Loan $loan): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in(array_keys(LoanService::TRANSICIONES))],
        ]);

        $this->prestamos->cambiarEstado($loan, $datos['estado'], $request->user());

        if ($datos['estado'] === Loan::CANCELADO) {
            return redirect()->route('prestamos.index')->with('ok', 'Préstamo cancelado.');
        }

        return redirect()->route('prestamos.show', $loan)->with('ok', 'Estado actualizado.');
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
