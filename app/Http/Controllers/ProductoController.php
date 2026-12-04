<?php
namespace App\Http\Controllers;

use App\Models\Entrada;
use App\Models\Categoria;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Entrada::with(['categoria', 'proveedor'])->orderBy('idEntrada', 'desc')->get();
        $categorias = Categoria::all();
        $proveedores = Proveedor::all();
        return view('dashboard.productos', compact('productos', 'categorias', 'proveedores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:20|unique:entradas,codigo',
            'nomProd' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'precioEntrada' => 'required|numeric|min:0',
            'precioVenta' => 'required|numeric|min:0',
            'idCategoria' => 'required|exists:categorias,idCategoria',
            'idProveedor' => 'required|exists:proveedor,idProveedor',
        ]);

        Entrada::create([
            'codigo' => $request->codigo,
            'nomProd' => $request->nomProd,
            'stock' => $request->stock,
            'fecha' => Carbon::today()->toDateString(),
            'precioEntrada' => $request->precioEntrada,
            'precioVenta' => $request->precioVenta,
            'total' => $request->stock * $request->precioEntrada,
            'idCategoria' => $request->idCategoria,
            'idProveedor' => $request->idProveedor,
        ]);

        return redirect()->route('productos.index')->with('success', 'Producto registrado en el inventario.');
    }
}
