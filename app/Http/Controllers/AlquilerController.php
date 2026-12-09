<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlquilerRequest;
use App\Http\Requests\StoreAlquilerRequest;
use App\Http\Requests\UpdateAlquilerRequest;
use App\Models\Alquiler;
use App\Models\Cliente;
use App\Models\PersonalAlmacen;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class AlquilerController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'fecha'     => ['nullable', 'date_format:Y-m-d'],
            'estado'    => ['nullable', Rule::in(Alquiler::ESTADOS)],
            'encargado' => ['nullable', 'integer'],
        ], [
            'fecha.date_format' => 'La fecha del filtro no es válida.',
            'estado.in'         => 'El estado del filtro no es válido.',
        ]);

        $alquileres = Alquiler::query()
            ->visiblesPara($request->user())
            ->with(['cliente', 'personalAlmacen'])
            ->when($request->filled('fecha'),
                fn ($q) => $q->delDia(Carbon::parse($request->input('fecha'))))
            ->when($request->filled('estado'),
                fn ($q) => $q->where('estado', $request->input('estado')))
            ->when($request->filled('encargado'),
                fn ($q) => $q->where('personal_almacen_id', $request->input('encargado')))
            ->when($request->filled('buscar'), function ($q) use ($request) {
                $buscar = trim($request->input('buscar'));
                $q->whereHas('cliente', function ($c) use ($buscar) {
                    $c->where(function ($c) use ($buscar) {
                        $c->where('apellidos', 'ilike', "%$buscar%")
                          ->orWhere('documento', 'like', "$buscar%");
                    });
                });
            })
            ->orderByDesc('fecha_salida')
            ->paginate(15)
            ->withQueryString();

        return view('alquileres.index', [
            'alquileres' => $alquileres,
            'encargados' => PersonalAlmacen::orderBy('apellidos')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $alquiler = new Alquiler([
            'cliente_id'          => $request->query('cliente'),
            'personal_almacen_id' => $request->query('encargado'),
        ]);

        return view('alquileres.create', $this->datosFormulario(
            $alquiler, $request->query('fecha'), $request->query('hora')));
    }

    public function store(StoreAlquilerRequest $request)
    {
        $alquiler = Alquiler::create($this->datosDe($request) + ['estado' => 'pendiente']);

        return redirect()->route('alquileres.show', $alquiler)
            ->with('ok', 'Alquiler programado para el '
                . $alquiler->fecha_salida->format('d/m/Y H:i') . '.');
    }

    public function show(Alquiler $alquiler)
    {
        Gate::authorize('view', $alquiler);

        $alquiler->load(['cliente', 'personalAlmacen', 'devolucion']);

        return view('alquileres.show', ['alquiler' => $alquiler]);
    }

    public function edit(Alquiler $alquiler)
    {
        Gate::authorize('update', $alquiler);

        return view('alquileres.edit', $this->datosFormulario(
            $alquiler,
            $alquiler->fecha_salida->toDateString(),
            $alquiler->fecha_salida->format('H:i'),
        ));
    }

    public function update(UpdateAlquilerRequest $request, Alquiler $alquiler)
    {
        Gate::authorize('update', $alquiler);

        $alquiler->update($this->datosDe($request));

        return redirect()->route('alquileres.show', $alquiler)
            ->with('ok', 'Alquiler actualizado.');
    }

    public function cambiarEstado(Request $request, Alquiler $alquiler)
    {
        Gate::authorize('cambiarEstado', $alquiler);

        $datos = $request->validate([
            'estado' => ['required', Rule::in($alquiler->transicionesPermitidas())],
        ], [
            'estado.in' => 'No se puede pasar de ' . $alquiler->estado . ' a ese estado.',
        ]);

        $alquiler->update(['estado' => $datos['estado']]);

        return redirect()->route('alquileres.show', $alquiler)
            ->with('ok', 'Alquiler marcado como ' . $datos['estado'] . '.');
    }

    private function datosFormulario(Alquiler $alquiler, ?string $fecha, ?string $hora): array
    {
        return [
            'alquiler'   => $alquiler,
            'clientes'   => Cliente::orderBy('apellidos')->orderBy('nombres')->get(),
            'encargados' => PersonalAlmacen::activos()->orderBy('apellidos')->get(),
            'turnos'     => Alquiler::turnos(),
            'fecha'      => $fecha,
            'hora'       => $hora,
        ];
    }

    private function datosDe(AlquilerRequest $request): array
    {
        $datos  = $request->validated();
        $inicio = Carbon::parse($datos['fecha_salida']);

        return [
            'cliente_id'          => $datos['cliente_id'],
            'personal_almacen_id' => $datos['personal_almacen_id'],
            'fecha_salida'        => $inicio,
            'fecha_retorno'       => $inicio->copy()->addMinutes(Alquiler::DURACION_MINUTOS),
            'equipo_detalle'      => $datos['equipo_detalle'],
        ];
    }
}