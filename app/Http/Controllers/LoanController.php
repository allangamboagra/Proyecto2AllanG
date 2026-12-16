<?php

namespace App\Http\Controllers;

use App\Http\Requests\CambiarEstadoRequest;
use App\Http\Requests\PrestamoRequest;
use App\Models\Loan;
use App\Services\LoanService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LoanController extends Controller
{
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
            ->estado($estado)
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('prestamos.index', [
            'prestamos' => $prestamos,
            'estado' => $estado,
            'estados' => Loan::ESTADOS,
        ]);
    }

    /**
     * Formulario de solicitud. Los datos y las fechas permitidas están en LoanService.
     */
    public function create(Request $request): View
    {
        return view('prestamos.create', $this->prestamos->datosFormulario(
            $request->query('equipo'),
            $request->query('inicio'),
        ));
    }

    /**
     * Registra la solicitud. Las reglas de fechas y traslape están en LoanService.
     */
    public function store(PrestamoRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $prestamo = $this->prestamos->crear(
            $request->user(),
            $datos['equipos'],
            $datos['inicio'],
            $datos['fin'],
        );

        return redirect()->route('prestamos.show', $prestamo)->with('ok', 'Solicitud registrada.');
    }

    /**
     * Detalle del préstamo y las acciones permitidas para su estado.
     */
    public function show(Loan $loan): View
    {
        $loan->load(['user', 'operator', 'equipment.category']);

        return view('prestamos.show', [
            'loan' => $loan,
            'siguientes' => $this->prestamos->siguientesEstados($loan),
        ]);
    }

    /**
     * Cambia el estado del préstamo. La validación de la transición está en LoanService.
     */
    public function cambiarEstado(CambiarEstadoRequest $request, Loan $loan): RedirectResponse
    {
        $estado = $request->validated()['estado'];

        $this->prestamos->cambiarEstado($loan, $estado, $request->user());

        if ($estado === Loan::CANCELADO) {
            return redirect()->route('prestamos.index')->with('ok', 'Préstamo cancelado.');
        }

        return redirect()->route('prestamos.show', $loan)->with('ok', 'Estado actualizado.');
    }
}
