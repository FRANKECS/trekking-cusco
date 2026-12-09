<?php

namespace App\Http\Controllers;

use App\Models\Alquiler;
use App\Models\PersonalAlmacen;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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
                          ->orWhere('dni', 'like', "$buscar%");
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
}