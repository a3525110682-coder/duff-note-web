@extends('layouts.app')

@section('header_title', 'Productos')
@section('header_subtitle', 'Inventario y catálogo general')

@push('styles')
<style>
    .card-box { background: var(--white); border: 1px solid var(--border); border-radius: 18px; padding: 22px; box-shadow: var(--shadow-sm); margin-bottom: 22px; }
    .form-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; align-items: end; }
    label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 5px; }
    select, input { width: 100%; height: 40px; padding: 0 12px; border: 1.5px solid var(--border); border-radius: 10px; font-size: 13.5px; background: #FAFAF7; }
    .btn-primary { height: 40px; background: var(--forest); color: var(--white); border: none; border-radius: 10px; padding: 0 18px; font-weight: 600; cursor: pointer; }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted); padding: 11px; border-bottom: 1px solid var(--border); }
    td { padding: 13px 11px; font-size: 13.5px; border-bottom: 1px solid #F1F3EE; }
    .stock-pill { background: var(--sage-bg); color: var(--forest-dark); padding: 4px 10px; border-radius: 999px; font-weight: 700; font-size: 12.5px; }
</style>
@endpush

@section('content')
    <div class="card-box">
        <form action="{{ route('productos.store') }}" method="POST" class="form-grid">
            @csrf
            <div><label>Código</label><input type="text" name="codigo" placeholder="ART005" required></div>
            <div><label>Nombre del Producto</label><input type="text" name="nomProd" placeholder="Nombre comercial" required></div>
            <div><label>Stock Inicial</label><input type="number" name="stock" min="0" placeholder="0" required></div>
            <div><label>Precio Compra ($)</label><input type="number" step="0.01" name="precioEntrada" placeholder="0.00" required></div>
            <div><label>Precio Venta ($)</label><input type="number" step="0.01" name="precioVenta" placeholder="0.00" required></div>
            <div>
                <label>Categoría</label>
                <select name="idCategoria" required>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->idCategoria }}">{{ $cat->categoria }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Proveedor</label>
                <select name="idProveedor" required>
                    @foreach($proveedores as $prov)
                        <option value="{{ $prov->idProveedor }}">{{ $prov->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div><button type="submit" class="btn-primary" style="width:100%;">+ Guardar Producto</button></div>
        </form>
    </div>

    <div class="card-box">
        <table>
            <thead>
                <tr><th>Código</th><th>Producto</th><th>Categoría</th><th>Proveedor</th><th>Stock</th><th>Compra</th><th>Venta</th></tr>
            </thead>
            <tbody>
                @foreach($productos as $p)
                    <tr>
                        <td><strong>{{ $p->codigo }}</strong></td>
                        <td>{{ $p->nomProd }}</td>
                        <td>{{ $p->categoria->categoria ?? '-' }}</td>
                        <td>{{ $p->proveedor->nombre ?? '-' }}</td>
                        <td><span class="stock-pill">{{ $p->stock }} uds</span></td>
                        <td>${{ number_format($p->precioEntrada, 2) }}</td>
                        <td><strong>${{ number_format($p->precioVenta, 2) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
