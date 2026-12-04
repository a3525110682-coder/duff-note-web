<?php
namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::orderByDesc('idCliente')->get();
        return view('dashboard.clientes', compact('clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido' => 'nullable|string|max:50',
            'documento' => 'nullable|string|max:13',
            'direccion' => 'nullable|string|max:100',
            'telefono' => 'required|string|max:10',
            'correo' => 'nullable|email|max:50',
        ]);

        Cliente::create($request->only(['nombre', 'apellido', 'documento', 'direccion', 'telefono', 'correo']));
        return redirect()->route('clientes.index')->with('success', 'Cliente registrado.');
    }
}
