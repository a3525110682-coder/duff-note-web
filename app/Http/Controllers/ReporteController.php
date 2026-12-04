<?php
namespace App\Http\Controllers;

use App\Models\Salida;
use App\Models\Entrada;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $desde = $request->get('desde', Carbon::today()->startOfMonth()->toDateString());
        $hasta = $request->get('hasta', Carbon::today()->toDateString());

        $ventas = Salida::with('cliente')
            ->whereBetween('fecha', [$desde, $hasta])
            ->orderByDesc('idSalida')
            ->get();

        $totalIngresos = $ventas->sum('total');
        $valorInventario = Entrada::all()->sum(fn($p) => $p->stock * $p->precioEntrada);
        $stockBajo = Entrada::where('stock', '<=', 20)->get();

        return view('dashboard.reportes', compact('ventas', 'totalIngresos', 'valorInventario', 'stockBajo', 'desde', 'hasta'));
    }
}
