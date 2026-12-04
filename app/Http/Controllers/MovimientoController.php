<?php
namespace App\Http\Controllers;

use App\Models\Entrada;
use App\Models\Proveedor;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovimientoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        $productos = Entrada::with('proveedor')->orderBy('nomProd')->get();
        $proveedores = Proveedor::orderBy('nombre')->get();

        $movimientos = MovimientoInventario::with(['producto.proveedor'])
            ->when($buscar, function ($query) use ($buscar) {
                $query->whereHas('producto', function ($q) use ($buscar) {
                    $q->where('nomProd', 'like', "%{$buscar}%")
                      ->orWhere('codigo', 'like', "%{$buscar}%");
                });
            })
            ->orderByDesc('idMovimiento')
            ->get();

        return view('dashboard.movimientos', compact('productos', 'proveedores', 'movimientos', 'buscar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idProducto' => 'required|exists:entradas,idEntrada',
            'tipo' => 'required|in:ENTRADA,SALIDA',
            'cantidad' => 'required|integer|min:1',
            'idProveedor' => 'nullable|exists:proveedor,idProveedor',
            'observacion' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $producto = Entrada::lockForUpdate()->findOrFail($request->idProducto);

            if ($request->tipo === 'SALIDA' && $producto->stock < $request->cantidad) {
                throw new \Exception("Stock insuficiente para salida. Disponible: {$producto->stock}");
            }

            if ($request->tipo === 'ENTRADA') {
                $producto->increment('stock', $request->cantidad);
                if ($request->filled('idProveedor')) {
                    $producto->idProveedor = $request->idProveedor;
                    $producto->save();
                }
            } else {
                $producto->decrement('stock', $request->cantidad);
            }

            MovimientoInventario::create([
                'idProducto' => $producto->idEntrada,
                'tipo' => $request->tipo,
                'cantidad' => $request->cantidad,
                'observacion' => $request->observacion ?? 'Ajuste manual de inventario',
            ]);

            DB::commit();
            return redirect()->route('movimientos.index')->with('success', 'Movimiento registrado y stock actualizado.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
