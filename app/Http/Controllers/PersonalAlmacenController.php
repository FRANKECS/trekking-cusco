<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePersonalAlmacenRequest;
use App\Http\Requests\UpdatePersonalAlmacenRequest;
use App\Models\PersonalAlmacen;
use App\Models\User;
use Illuminate\Http\Request;

class PersonalAlmacenController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));
        $turno  = $request->input('turno', '');
        $estado = $request->input('estado', 'activos');

        $personal = PersonalAlmacen::query()
            ->with('user')
            ->withCount('alquileres')
            ->when($buscar, function ($consulta, $buscar) {
                $consulta->where(function ($q) use ($buscar) {
                    $q->where('dni', 'like', "$buscar%")
                      ->orWhere('codigo_empleado', 'ilike', "$buscar%")
                      ->orWhere('apellidos', 'ilike', "%$buscar%")
                      ->orWhere('nombres', 'ilike', "%$buscar%");
                });
            })
            ->deTurno($turno)
            ->when($estado === 'activos', fn ($q) => $q->activos())
            ->when($estado === 'inactivos', fn ($q) => $q->where('activo', false))
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(10)
            ->withQueryString();

        $turnos = PersonalAlmacen::TURNOS;

        return view('personal-almacen.index', compact('personal', 'buscar', 'turno', 'estado', 'turnos'));
    }

    public function create()
    {
        return view('personal-almacen.create', [
            'trabajador' => new PersonalAlmacen(),
            'turnos'     => PersonalAlmacen::TURNOS,
            'usuarios'   => $this->usuariosDisponibles(),
        ]);
    }

    public function store(StorePersonalAlmacenRequest $request)
    {
        $trabajador = PersonalAlmacen::create($request->validated());

        return redirect()->route('personal-almacen.show', $trabajador)
            ->with('ok', 'Trabajador de almacén registrado correctamente.');
    }

    public function show(PersonalAlmacen $personalAlmacen)
    {
        $personalAlmacen->load('user');

        $alquileres = $personalAlmacen->alquileres()
            ->with(['cliente', 'devolucion'])
            ->latest('fecha_salida')
            ->take(5)
            ->get();

        return view('personal-almacen.show', [
            'trabajador' => $personalAlmacen,
            'alquileres' => $alquileres,
        ]);
    }

    public function edit(PersonalAlmacen $personalAlmacen)
    {
        return view('personal-almacen.edit', [
            'trabajador' => $personalAlmacen,
            'turnos'     => PersonalAlmacen::TURNOS,
            'usuarios'   => $this->usuariosDisponibles($personalAlmacen->user_id),
        ]);
    }

    public function update(UpdatePersonalAlmacenRequest $request, PersonalAlmacen $personalAlmacen)
    {
        $personalAlmacen->update($request->validated());

        return redirect()->route('personal-almacen.show', $personalAlmacen)
            ->with('ok', 'Datos del trabajador actualizados.');
    }

    public function cambiarEstado(PersonalAlmacen $personalAlmacen)
    {
        if ($personalAlmacen->activo && $personalAlmacen->alquileres()->where('estado', 'activo')->exists()) {
            return back()->with('error', 'No se puede desactivar: tiene alquileres activos a su cargo.');
        }

        $personalAlmacen->update(['activo' => ! $personalAlmacen->activo]);

        $mensaje = $personalAlmacen->activo ? 'Trabajador reactivado.' : 'Trabajador desactivado.';

        return back()->with('ok', $mensaje);
    }

    private function usuariosDisponibles(?int $actualId = null)
    {
        return User::where('rol', 'almacen')
            ->where(function ($q) use ($actualId) {
                $q->whereDoesntHave('personalAlmacen');
                if ($actualId) {
                    $q->orWhere('id', $actualId);
                }
            })
            ->orderBy('name')
            ->get();
    }
}