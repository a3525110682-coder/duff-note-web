@extends('layouts.app')

@section('header_title', 'Reportes')
@section('header_subtitle', 'Análisis de ingresos y alertas de inventario')

@push('styles')
<style>
    .card-box { background: var(--white); border: 1px solid var(--border); border-radius: 18px; padding: 22px; box-shadow: var(--shadow-sm); margin-bottom: 22px; }
    .summary-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 22px; }
    .stat { background: var(--white); border: 1px solid var(--border); border-radius: 16px; padding: 20px; }
    .stat span { font-size: 12.5px; color: var(--text-muted); font-weight: 600; }
    .stat strong { display: block; font-size: 24px; color: var(--forest-dark); margin-top: 6px; }
    input { height: 38px; padding: 0 12px; border: 1.5px solid var(--border); border-radius: 10px; }
    .btn-primary { height: 38px; background: var(--forest); color: white; border: none; border-radius: 10px; padding: 0 16px; font-weight: 600; cursor: pointer; }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted); padding: 11px; border-bottom: 1px solid var(--border); }
    td { padding: 12px 11px; font-size: 13.5px; border-bottom: 1px solid #F1F3EE; }
</style>
@endpush

@section('content')
    <div class="card-box" style="display:flex; justify-content:space-between; align-items:center;">
        <form action="{{ route('reportes.index') }}" method="GET" style="display:flex; gap:12px; align-items:center;">
            <label style="font-size:13px; font-weight:600;">Desde:</label>
            <input type="date" name="desde" value="{{ $desde }}">
            <label style="font-size:13px; font-weight:600;">Hasta:</label>
            <input type="date" name="hasta" value="{{ $hasta }}">
            <button type="submit" class="btn-primary">Filtrar Periodo</button>
        </form>
        <button type="button" onclick="window.print()" class="btn-primary" style="background:#D97706;">Imprimir Reporte</button>
    </div>

    <div class="summary-row">
        <div class="stat"><span>Ingresos del Periodo</span><strong>${{ number_format($totalIngresos, 2) }}</strong></div>
        <div class="stat"><span>Valor Total en Almacén</span><strong>${{ number_format($valorInventario, 2) }}</strong></div>
        <div class="stat"><span>Productos con Stock Bajo (≤20)</span><strong>{{ $stockBajo->count() }}</strong></div>
    </div>

    <div class="card-box">
        <h3 style="font-size:16px; margin-bottom:12px;">Detalle de Ventas en el Periodo</h3>
        <table>
            <thead><tr><th>Folio</th><th>Fecha</th><th>Cliente</th><th>Método</th><th>Total</th></tr></thead>
            <tbody>
                @forelse($ventas as $v)
                    <tr>
                        <td><strong>{{ $v->numero_salida }}</strong></td>
                        <td>{{ $v->fecha }}</td>
                        <td>{{ $v->cliente->nombre ?? 'Público' }} {{ $v->cliente->apellido ?? 'General' }}</td>
                        <td>{{ $v->metodo_pago }}</td>
                        <td><strong>${{ number_format($v->total, 2) }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center; padding:20px; color:var(--text-muted);">No hay ventas en las fechas seleccionadas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
