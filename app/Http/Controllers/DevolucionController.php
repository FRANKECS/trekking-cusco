<?php

namespace App\Http\Controllers;

use App\Models\Alquiler;
use App\Models\Devolucion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DevolucionController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $request->string('buscar')->trim()->toString();

        $devoluciones = Devolucion::query()
            ->with(['alquiler.cliente', 'alquiler.personalAlmacen'])
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where('estado_equipo', 'ilike', "%{$buscar}%")
                    ->orWhereHas('alquiler', function ($q) use ($buscar) {
                        $q->where('equipo_detalle', 'ilike', "%{$buscar}%")
                            ->orWhereHas('cliente', function ($qc) use ($buscar) {
                                $qc->where('documento', 'ilike', "%{$buscar}%")
                                    ->orWhere('nombres', 'ilike', "%{$buscar}%")
                                    ->orWhere('apellidos', 'ilike', "%{$buscar}%");
                            });
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('devoluciones.index', compact('devoluciones', 'buscar'));
    }

    public function create(Request $request): View
    {
        $alquileresPendientes = Alquiler::with('cliente')
            ->where('estado', 'entregado')
            ->whereDoesntHave('devolucion')
            ->orderBy('fecha_retorno')
            ->get();

        $alquilerSeleccionadoId = $request->integer('alquiler_id');

        return view('devoluciones.create', compact('alquileresPendientes', 'alquilerSeleccionadoId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'alquiler_id' => [
                'required',
                Rule::exists('alquileres', 'id')->where('estado', 'entregado'),
                'unique:devoluciones,alquiler_id',
            ],
            'estado_equipo'       => ['required', 'string', 'max:100'],
            'observaciones_danos' => ['nullable', 'string', 'max:1000'],
            'penalidad'           => ['required', 'numeric', 'min:0', 'max:99999.99'],
        ], [
            'alquiler_id.exists' => 'Solo se puede registrar devolución de un alquiler en estado entregado.',
            'alquiler_id.unique' => 'Este alquiler ya tiene una devolución registrada.',
        ]);

        DB::transaction(function () use ($datos) {
            Devolucion::create($datos);

            Alquiler::where('id', $datos['alquiler_id'])
                ->update(['estado' => 'devuelto']);
        });

        return redirect()
            ->route('devoluciones.index')
            ->with('success', 'Devolución registrada y alquiler marcado como devuelto.');
    }

    public function show(Devolucion $devolucion): View
    {
        $devolucion->load(['alquiler.cliente', 'alquiler.personalAlmacen']);

        return view('devoluciones.show', compact('devolucion'));
    }

    public function edit(Devolucion $devolucion): View
    {
        $devolucion->load('alquiler.cliente');

        return view('devoluciones.edit', compact('devolucion'));
    }

    public function update(Request $request, Devolucion $devolucion): RedirectResponse
    {
        $datos = $request->validate([
            'estado_equipo'       => ['required', 'string', 'max:100'],
            'observaciones_danos' => ['nullable', 'string', 'max:1000'],
            'penalidad'           => ['required', 'numeric', 'min:0', 'max:99999.99'],
        ]);

        $devolucion->update($datos);

        return redirect()
            ->route('devoluciones.index')
            ->with('success', 'Registro de devolución actualizado correctamente.');
    }

    public function destroy(Devolucion $devolucion): RedirectResponse
    {
        DB::transaction(function () use ($devolucion) {
            $alquiler = $devolucion->alquiler;
            $devolucion->delete();

            if ($alquiler) {
                $alquiler->update(['estado' => 'entregado']);
            }
        });

        return redirect()
            ->route('devoluciones.index')
            ->with('success', 'Devolución anulada; el alquiler volvió a estado entregado.');
    }
}