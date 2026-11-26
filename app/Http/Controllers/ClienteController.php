<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        $clientes = Cliente::query()
            ->when($buscar, function ($consulta, $buscar) {
                $consulta->where(function ($q) use ($buscar) {
                    $q->where('documento', 'like', "$buscar%")
                      ->orWhere('apellidos', 'ilike', "%$buscar%")
                      ->orWhere('nombres', 'ilike', "%$buscar%");
                });
            })
            ->withCount('alquileres')
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'buscar'));
    }

    public function create()
    {
        return view('clientes.create', ['cliente' => new Cliente()]);
    }

    public function store(StoreClienteRequest $request)
    {
        $cliente = Cliente::create($request->validated());

        return redirect()->route('clientes.show', $cliente)
            ->with('ok', 'Cliente registrado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        $alquileres = $cliente->alquileres()
            ->with(['personalAlmacen', 'devolucion'])
            ->latest('fecha_salida')
            ->take(5)
            ->get();

        return view('clientes.show', compact('cliente', 'alquileres'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        $cliente->update($request->validated());

        return redirect()->route('clientes.show', $cliente)
            ->with('ok', 'Datos del cliente actualizados.');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->alquileres()->exists()) {
            return back()->with('error', 'No se puede eliminar: el cliente tiene alquileres registrados.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('ok', 'Cliente eliminado.');
    }
}