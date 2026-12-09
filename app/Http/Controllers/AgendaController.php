<?php

namespace App\Http\Controllers;

use App\Models\Alquiler;
use App\Models\PersonalAlmacen;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AgendaController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'fecha'     => ['nullable', 'date_format:Y-m-d'],
            'encargado' => ['nullable', 'integer'],
        ], [
            'fecha.date_format' => 'La fecha no es válida.',
        ]);

        $user      = $request->user();
        $fecha     = $request->filled('fecha')
            ? Carbon::parse($request->input('fecha'))->startOfDay()
            : today();
        $encargado = $user->tieneRol('almacen')
            ? $user->personalAlmacen
            : ($request->filled('encargado')
                ? PersonalAlmacen::find($request->input('encargado'))
                : PersonalAlmacen::activos()->orderBy('apellidos')->first());

        $alquileres = $encargado
            ? Alquiler::query()
                ->where('personal_almacen_id', $encargado->id)
                ->delDia($fecha)
                ->with('cliente')
                ->get()
                ->keyBy(fn (Alquiler $a) => $a->fecha_salida->format('H:i'))
            : collect();

        return view('agenda', [
            'fecha'      => $fecha,
            'encargado'  => $encargado,
            'encargados' => PersonalAlmacen::activos()->orderBy('apellidos')->get(),
            'turnos'     => Alquiler::turnos(),
            'alquileres' => $alquileres,
        ]);
    }
}