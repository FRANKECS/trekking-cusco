<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $request->string('buscar')->trim()->toString();

        $clientes = Cliente::query()
            ->withCount('alquileres')
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where('documento', 'ilike', "%{$buscar}%")
                    ->orWhere('nombres', 'ilike', "%{$buscar}%")
                    ->orWhere('apellidos', 'ilike', "%{$buscar}%");
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'buscar'));
    }

    public function create(): View
    {
        return view('clientes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'documento'        => ['required', 'string', 'max:20', 'unique:clientes,documento'],
            'nombres'          => ['required', 'string', 'max:100'],
            'apellidos'        => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->format('Y-m-d')],
            'nacionalidad'     => ['required', 'string', 'max:60'],
            'telefono'         => ['nullable', 'string', 'max:25'],
            'correo'           => ['nullable', 'email', 'max:120'],
        ], [
            'fecha_nacimiento.before_or_equal' => 'El cliente debe ser mayor de 18 años para alquilar equipos.',
        ]);

        Cliente::create($datos);

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente registrado correctamente.');
    }

    public function show(Cliente $cliente): View
    {
        $cliente->load(['alquileres' => fn ($query) => $query->with('personalAlmacen', 'devolucion')->latest()]);

        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $datos = $request->validate([
            'documento'        => ['required', 'string', 'max:20', Rule::unique('clientes', 'documento')->ignore($cliente->id)],
            'nombres'          => ['required', 'string', 'max:100'],
            'apellidos'        => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->format('Y-m-d')],
            'nacionalidad'     => ['required', 'string', 'max:60'],
            'telefono'         => ['nullable', 'string', 'max:25'],
            'correo'           => ['nullable', 'email', 'max:120'],
        ], [
            'fecha_nacimiento.before_or_equal' => 'El cliente debe ser mayor de 18 años para alquilar equipos.',
        ]);

        $cliente->update($datos);

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Datos del cliente actualizados.');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        if ($cliente->alquileres()->exists()) {
            return redirect()
                ->route('clientes.index')
                ->with('error', 'No se puede eliminar el cliente porque tiene alquileres registrados.');
        }

        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}