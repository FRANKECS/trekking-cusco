<?php

namespace App\Http\Controllers;

use App\Models\PersonalAlmacen;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PersonalAlmacenController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $request->string('buscar')->trim()->toString();

        $personal = PersonalAlmacen::query()
            ->with('user')
            ->withCount('alquileres')
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where('dni', 'ilike', "%{$buscar}%")
                    ->orWhere('codigo_empleado', 'ilike', "%{$buscar}%")
                    ->orWhere('nombres', 'ilike', "%{$buscar}%")
                    ->orWhere('apellidos', 'ilike', "%{$buscar}%");
            })
            ->orderByDesc('activo')
            ->orderBy('apellidos')
            ->paginate(10)
            ->withQueryString();

        return view('personal-almacen.index', compact('personal', 'buscar'));
    }

    public function create(): View
    {
        $usuariosDisponibles = User::where('rol', 'almacen')
            ->whereDoesntHave('personalAlmacen')
            ->orderBy('name')
            ->get();

        return view('personal-almacen.create', compact('usuariosDisponibles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'user_id'         => ['nullable', 'exists:users,id', 'unique:personal_almacen,user_id'],
            'dni'             => ['required', 'string', 'size:8', 'unique:personal_almacen,dni'],
            'nombres'         => ['required', 'string', 'max:100'],
            'apellidos'       => ['required', 'string', 'max:100'],
            'turno'           => ['required', 'string', 'max:60'],
            'codigo_empleado' => ['required', 'string', 'max:20', 'unique:personal_almacen,codigo_empleado'],
            'activo'          => ['nullable', 'boolean'],
        ]);

        $datos['activo'] = $request->boolean('activo');

        PersonalAlmacen::create($datos);

        return redirect()
            ->route('personal-almacen.index')
            ->with('success', 'Personal de almacén registrado correctamente.');
    }

    public function show(PersonalAlmacen $personalAlmacen): View
    {
        $personalAlmacen->load([
            'user',
            'alquileres' => fn ($query) => $query->with('cliente', 'devolucion')->latest(),
        ]);

        return view('personal-almacen.show', compact('personalAlmacen'));
    }

    public function edit(PersonalAlmacen $personalAlmacen): View
    {
        $usuariosDisponibles = User::where('rol', 'almacen')
            ->where(function ($query) use ($personalAlmacen) {
                $query->whereDoesntHave('personalAlmacen')
                    ->orWhere('id', $personalAlmacen->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('personal-almacen.edit', compact('personalAlmacen', 'usuariosDisponibles'));
    }

    public function update(Request $request, PersonalAlmacen $personalAlmacen): RedirectResponse
    {
        $datos = $request->validate([
            'user_id'         => ['nullable', 'exists:users,id', Rule::unique('personal_almacen', 'user_id')->ignore($personalAlmacen->id)],
            'dni'             => ['required', 'string', 'size:8', Rule::unique('personal_almacen', 'dni')->ignore($personalAlmacen->id)],
            'nombres'         => ['required', 'string', 'max:100'],
            'apellidos'       => ['required', 'string', 'max:100'],
            'turno'           => ['required', 'string', 'max:60'],
            'codigo_empleado' => ['required', 'string', 'max:20', Rule::unique('personal_almacen', 'codigo_empleado')->ignore($personalAlmacen->id)],
            'activo'          => ['nullable', 'boolean'],
        ]);

        $datos['activo'] = $request->boolean('activo');

        $personalAlmacen->update($datos);

        return redirect()
            ->route('personal-almacen.index')
            ->with('success', 'Datos del personal actualizados.');
    }

    public function destroy(PersonalAlmacen $personalAlmacen): RedirectResponse
    {
        if ($personalAlmacen->alquileres()->exists()) {
            return redirect()
                ->route('personal-almacen.index')
                ->with('error', 'No se puede eliminar al trabajador porque tiene alquileres atendidos. Puede marcarlo como inactivo.');
        }

        $personalAlmacen->delete();

        return redirect()
            ->route('personal-almacen.index')
            ->with('success', 'Personal de almacén eliminado correctamente.');
    }
}