<?php

namespace App\Http\Controllers;

use App\Models\Alquiler;
use App\Models\Cliente;
use App\Models\PersonalAlmacen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlquilerController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $request->string('buscar')->trim()->toString();
        $estado = $request->string('estado')->trim()->toString();

        $alquileres = Alquiler::query()
            ->with(['cliente', 'personalAlmacen', 'devolucion'])
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where('equipo_detalle', 'ilike', "%{$buscar}%")
                    ->orWhereHas('cliente', function ($q) use ($buscar) {
                        $q->where('documento', 'ilike', "%{$buscar}%")
                            ->orWhere('nombres', 'ilike', "%{$buscar}%")
                            ->orWhere('apellidos', 'ilike', "%{$buscar}%");
                    });
            })
            ->when(in_array($estado, ['reservado', 'entregado', 'devuelto', 'cancelado'], true), function ($query) use ($estado) {
                $query->where('estado', $estado);
            })
            ->orderByDesc('fecha_salida')
            ->paginate(10)
            ->withQueryString();

        return view('alquileres.index', compact('alquileres', 'buscar', 'estado'));
    }

    public function create(): View
    {
        $clientes = Cliente::orderBy('apellidos')->get();
        $personalActivo = PersonalAlmacen::where('activo', true)->orderBy('apellidos')->get();

        return view('alquileres.create', compact('clientes', 'personalActivo'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'cliente_id'          => ['required', 'exists:clientes,id'],
            'personal_almacen_id' => [
                'required',
                Rule::exists('personal_almacen', 'id')->where('activo', true),
            ],
            'fecha_salida'        => ['required', 'date'],
            'fecha_retorno'       => ['required', 'date', 'after:fecha_salida'],
            'equipo_detalle'      => ['required', 'string', 'max:1000'],
            'estado'              => ['required', Rule::in(['reservado', 'entregado'])],
        ], [
            'personal_almacen_id.exists' => 'El personal seleccionado debe estar activo en el almacén.',
            'fecha_retorno.after'        => 'La fecha de retorno debe ser posterior a la fecha de salida.',
        ]);

        Alquiler::create($datos);

        return redirect()
            ->route('alquileres.index')
            ->with('success', 'Alquiler registrado correctamente.');
    }

    public function show(Alquiler $alquiler): View
    {
        $alquiler->load(['cliente', 'personalAlmacen', 'devolucion']);

        return view('alquileres.show', compact('alquiler'));
    }

    public function edit(Alquiler $alquiler): View
    {
        $clientes = Cliente::orderBy('apellidos')->get();
        $personalActivo = PersonalAlmacen::where('activo', true)
            ->orWhere('id', $alquiler->personal_almacen_id)
            ->orderBy('apellidos')
            ->get();

        return view('alquileres.edit', compact('alquiler', 'clientes', 'personalActivo'));
    }

    public function update(Request $request, Alquiler $alquiler): RedirectResponse
    {
        if ($alquiler->devolucion()->exists()) {
            return redirect()
                ->route('alquileres.show', $alquiler)
                ->with('error', 'No se puede modificar un alquiler que ya cuenta con una devolución registrada.');
        }

        $datos = $request->validate([
            'cliente_id'          => ['required', 'exists:clientes,id'],
            'personal_almacen_id' => [
                'required',
                Rule::exists('personal_almacen', 'id')->where(function ($query) use ($alquiler) {
                    $query->where('activo', true)->orWhere('id', $alquiler->personal_almacen_id);
                }),
            ],
            'fecha_salida'        => ['required', 'date'],
            'fecha_retorno'       => ['required', 'date', 'after:fecha_salida'],
            'equipo_detalle'      => ['required', 'string', 'max:1000'],
            'estado'              => ['required', Rule::in(['reservado', 'entregado', 'cancelado'])],
        ], [
            'fecha_retorno.after' => 'La fecha de retorno debe ser posterior a la fecha de salida.',
            'estado.in'           => 'Para marcar como devuelto debes registrar la devolución en el módulo de Devoluciones.',
        ]);

        $alquiler->update($datos);

        return redirect()
            ->route('alquileres.index')
            ->with('success', 'Alquiler actualizado correctamente.');
    }

    public function destroy(Alquiler $alquiler): RedirectResponse
    {
        if ($alquiler->devolucion()->exists()) {
            return redirect()
                ->route('alquileres.index')
                ->with('error', 'No se puede eliminar el alquiler porque ya tiene una devolución asociada.');
        }

        $alquiler->delete();

        return redirect()
            ->route('alquileres.index')
            ->with('success', 'Alquiler eliminado correctamente.');
    }
}