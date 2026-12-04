<?php
namespace App\Http\Controllers;

use App\Models\Entrada;
use App\Models\Cliente;
use App\Models\Salida;
use App\Models\DetalleSalida;
use App\Models\MovimientoInventario;
use App\Models\TipoPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class VentaController extends Controller
{
    public function index()
    {
        $productos = Entrada::where('stock', '>', 0)->orderBy('nomProd')->get();
        $clientes = Cliente::orderBy('idCliente')->get();
        $tiposPago = TipoPago::all();
        $historialVentas = Salida::with(['cliente', 'detalles.producto'])->orderByDesc('idSalida')->get();

        return view('dashboard.ventas', compact('productos', 'clientes', 'tiposPago', 'historialVentas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idCliente' => 'nullable|exists:cliente,idCliente',
            'monto_recibido' => 'required|numeric|min:0',
            'metodo_pago' => 'required|string|max:20',
            'items' => 'required|array|min:1',
            'items.*.idProducto' => 'required|exists:entradas,idEntrada',
            'items.*.cantidad' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $totalVenta = 0;
            $detallesParaInsertar = [];

            foreach ($request->items as $item) {
                $producto = Entrada::lockForUpdate()->findOrFail($item['idProducto']);

                if ($producto->stock < $item['cantidad']) {
                    throw new \Exception("Stock insuficiente para {$producto->nomProd}. Disponible: {$producto->stock}");
                }

                $importe = $producto->precioVenta * $item['cantidad'];
                $totalVenta += $importe;

                $detallesParaInsertar[] = [
                    'producto' => $producto,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $producto->precioVenta,
                    'importe' => $importe,
                ];
            }

            if ($request->monto_recibido < $totalVenta) {
                throw new \Exception("El monto recibido ($" . number_format($request->monto_recibido, 2) . ") es menor al total ($" . number_format($totalVenta, 2) . ").");
            }

            $cambio = $request->monto_recibido - $totalVenta;
            $hoy = Carbon::today()->toDateString();

            $secuencia = Salida::whereDate('fecha', $hoy)->count() + 1;
            $numeroSalida = Carbon::today()->format('d-m-Y') . '-' . str_pad($secuencia, 3, '0', STR_PAD_LEFT);

            $salida = Salida::create([
                'numero_salida' => $numeroSalida,
                'fecha' => $hoy,
                'idCliente' => $request->idCliente ?: 1,
                'responsable' => Auth::user()->usuario ?? 'admin',
                'total' => $totalVenta,
                'monto_recibido' => $request->monto_recibido,
                'cambio' => $cambio,
                'estado' => 'Pagado',
                'metodo_pago' => $request->metodo_pago,
            ]);

            foreach ($detallesParaInsertar as $det) {
                DetalleSalida::create([
                    'idSalida' => $salida->idSalida,
                    'idProducto' => $det['producto']->idEntrada,
                    'cantidad' => $det['cantidad'],
                    'precio_unitario' => $det['precio_unitario'],
                    'importe' => $det['importe'],
                ]);

                $det['producto']->decrement('stock', $det['cantidad']);

                MovimientoInventario::create([
                    'idProducto' => $det['producto']->idEntrada,
                    'tipo' => 'SALIDA',
                    'cantidad' => $det['cantidad'],
                    'observacion' => "Venta folio {$salida->numero_salida}",
                ]);
            }

            DB::commit();

            return redirect()->route('ventas.index')
                ->with('success', "Venta {$salida->numero_salida} registrada correctamente. Cambio: $" . number_format($cambio, 2));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
