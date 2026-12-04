<?php
namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::orderByDesc('idProveedor')->get();
        return view('dashboard.proveedores', compact('proveedores'));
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

        Proveedor::create($request->only(['nombre', 'apellido', 'documento', 'direccion', 'telefono', 'correo']));
        return redirect()->route('proveedores.index')->with('success', 'Proveedor registrado.');
    }
}
