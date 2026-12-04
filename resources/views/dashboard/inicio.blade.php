@extends('layouts.app')

@section('header_title', 'Inicio')
@section('header_subtitle', 'Resumen general del negocio')

@push('styles')
<style>
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 28px;
    }
    .kpi-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 22px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
    }
    .kpi-card.highlight {
        background: linear-gradient(135deg, var(--forest) 0%, #3A4B3C 100%);
        color: var(--white);
        border: none;
    }
    .kpi-label { font-size: 13px; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; }
    .kpi-card.highlight .kpi-label { color: rgba(255,255,255,0.8); }
    .kpi-value { font-size: 26px; font-weight: 700; }
    .kpi-sub { font-size: 12px; margin-top: 6px; color: var(--forest); font-weight: 600; }
    .kpi-card.highlight .kpi-sub { color: var(--sage-light); }
    .kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: var(--sage-bg);
        color: var(--forest);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .kpi-card.highlight .kpi-icon { background: rgba(255,255,255,0.14); color: var(--white); }

    .card-box {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 22px;
        box-shadow: var(--shadow-sm);
    }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th { text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted); padding: 11px; border-bottom: 1px solid var(--border); }
    td { padding: 13px 11px; font-size: 13.5px; border-bottom: 1px solid #F1F3EE; }
    .badge-paid { background: #ECFDF5; color: #065F46; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
</style>
@endpush

@section('content')
    <div class="kpi-grid">
        <div class="kpi-card highlight">
            <div>
                <div class="kpi-label">Ventas de Hoy</div>
                <div class="kpi-value">${{ number_format($ventasHoy, 2) }}</div>
                <div class="kpi-sub">Corte acumulado del día</div>
            </div>
            <div class="kpi-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        </div>
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Categorías</div>
                <div class="kpi-value">{{ $totalCategorias }}</div>
                <div class="kpi-sub">Líneas registradas</div>
            </div>
            <div class="kpi-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></div>
        </div>
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Productos Totales</div>
                <div class="kpi-value">{{ $totalProductos }}</div>
                <div class="kpi-sub">SKUs en inventario</div>
            </div>
            <div class="kpi-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div>
        </div>
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Proveedores</div>
                <div class="kpi-value">{{ $totalProveedores }}</div>
                <div class="kpi-sub">Distribuidores activos</div>
            </div>
            <div class="kpi-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></div>
        </div>
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Producto más vendido</div>
                <div class="kpi-value" style="font-size:18px;">{{ $masVendido->producto->nomProd ?? 'Sin registros' }}</div>
                <div class="kpi-sub">Popular ({{ $masVendido->total_vendido ?? 0 }})</div>
            </div>
            <div class="kpi-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></div>
        </div>
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Producto menos vendido</div>
                <div class="kpi-value" style="font-size:18px;">{{ $menosVendido->producto->nomProd ?? 'Sin registros' }}</div>
                <div class="kpi-sub">Bajo ({{ $menosVendido->total_vendido ?? 0 }})</div>
            </div>
            <div class="kpi-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/></svg></div>
        </div>
    </div>

    <div class="card-box">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2 style="font-size:16px;">Últimas Ventas Realizadas</h2>
            <a href="{{ route('ventas.index') }}" style="background:var(--forest); color:white; text-decoration:none; padding:8px 14px; border-radius:10px; font-size:13px; font-weight:600;">+ Ir a Caja</a>
        </div>
        <table>
            <thead>
                <tr><th>Folio</th><th>Fecha</th><th>Cliente</th><th>Método</th><th>Total</th><th>Estado</th></tr>
            </thead>
            <tbody>
                @forelse($ultimasVentas as $v)
                    <tr>
                        <td><strong>{{ $v->numero_salida }}</strong></td>
                        <td>{{ $v->fecha }}</td>
                        <td>{{ $v->cliente->nombre ?? 'Público' }} {{ $v->cliente->apellido ?? 'General' }}</td>
                        <td>{{ $v->metodo_pago }}</td>
                        <td><strong>${{ number_format($v->total, 2) }}</strong></td>
                        <td><span class="badge-paid">{{ $v->estado }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:20px;">No hay ventas registradas hoy.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
