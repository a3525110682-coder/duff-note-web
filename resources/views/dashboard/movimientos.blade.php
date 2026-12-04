@extends('layouts.app')

@section('header_title', 'Movimientos')
@section('header_subtitle', 'Historial de entradas y salidas de almacén')

@push('styles')
<style>
    .card-box { background: var(--white); border: 1px solid var(--border); border-radius: 18px; padding: 22px; box-shadow: var(--shadow-sm); margin-bottom: 22px; }
    .form-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; align-items: end; }
    label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 5px; }
    select, input { width: 100%; height: 40px; padding: 0 12px; border: 1.5px solid var(--border); border-radius: 10px; font-size: 13.5px; background: #FAFAF7; }
    .btn-primary { height: 40px; background: var(--forest); color: var(--white); border: none; border-radius: 10px; padding: 0 16px; font-weight: 600; cursor: pointer; }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted); padding: 11px; border-bottom: 1px solid var(--border); }
    td { padding: 13px 11px; font-size: 13.5px; border-bottom: 1px solid #F1F3EE; }
    .badge-in { background: #ECFDF5; color: #065F46; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
    .badge-out { background: #FEF2F2; color: #991B1B; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
</style>
@endpush

@section('content')
    <div class="card-box">
        <form action="{{ route('movimientos.store') }}" method="POST" class="form-grid">
            @csrf
            <div>
                <label>Producto</label>
                <select name="idProducto" required>
                    @foreach($productos as $prod)
                        <option value="{{ $prod->idEntrada }}">{{ $prod->nomProd }} ({{ $prod->stock }} uds)</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Tipo</label>
                <select name="tipo" required>
                    <option value="ENTRADA">ENTRADA (+ Stock)</option>
                    <option value="SALIDA">SALIDA (- Stock)</option>
                </select>
            </div>
            <div><label>Cantidad</label><input type="number" name="cantidad" min="1" placeholder="0" required></div>
            <div>
                <label>Proveedor</label>
                <select name="idProveedor">
                    <option value="">Mantener actual</option>
                    @foreach($proveedores as $prov)
                        <option value="{{ $prov->idProveedor }}">{{ $prov->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div style="grid-column: span 3;"><label>Observación</label><input type="text" name="observacion" placeholder="Motivo del movimiento"></div>
            <div><button type="submit" class="btn-primary" style="width:100%;">Registrar Movimiento</button></div>
        </form>
    </div>

    <div class="card-box">
        <table>
            <thead><tr><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Proveedor</th><th>Fecha</th><th>Observación</th></tr></thead>
            <tbody>
                @forelse($movimientos as $mov)
                    <tr>
                        <td><strong>{{ $mov->producto->nomProd ?? 'N/A' }}</strong></td>
                        <td><span class="{{ $mov->tipo === 'ENTRADA' ? 'badge-in' : 'badge-out' }}">{{ $mov->tipo }}</span></td>
                        <td><strong>{{ $mov->cantidad }}</strong></td>
                        <td>{{ $mov->producto->proveedor->nombre ?? 'Sin proveedor' }}</td>
                        <td>{{ $mov->fecha_movimiento }}</td>
                        <td>{{ $mov->observacion }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; padding:20px; color:var(--text-muted);">No hay movimientos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
