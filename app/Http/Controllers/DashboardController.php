<?php
namespace App\Http\Controllers;

use App\Models\Salida;
use App\Models\Categoria;
use App\Models\Entrada;
use App\Models\Proveedor;
use App\Models\DetalleSalida;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = Carbon::today()->toDateString();

        $ventasHoy = Salida::whereDate('fecha', $hoy)->sum('total');
        $totalCategorias = Categoria::count();
        $totalProductos = Entrada::count();
        $totalProveedores = Proveedor::count();

        $masVendido = DetalleSalida::select('idProducto', DB::raw('SUM(cantidad) as total_vendido'))
            ->groupBy('idProducto')
            ->orderByDesc('total_vendido')
            ->with('producto')
            ->first();

        $menosVendido = DetalleSalida::select('idProducto', DB::raw('SUM(cantidad) as total_vendido'))
            ->groupBy('idProducto')
            ->orderBy('total_vendido', 'asc')
            ->with('producto')
            ->first();

        $ultimasVentas = Salida::with('cliente')->orderByDesc('idSalida')->limit(6)->get();

        return view('dashboard.inicio', compact(
            'ventasHoy',
            'totalCategorias',
            'totalProductos',
            'totalProveedores',
            'masVendido',
            'menosVendido',
            'ultimasVentas'
        ));
    }
}
