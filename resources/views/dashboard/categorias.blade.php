@extends('layouts.app')

@section('header_title', 'Categorías')
@section('header_subtitle', 'Clasificación y ubicación en almacén')

@push('styles')
<style>
    .card-box { background: var(--white); border: 1px solid var(--border); border-radius: 18px; padding: 22px; box-shadow: var(--shadow-sm); margin-bottom: 22px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr 180px; gap: 14px; align-items: end; }
    label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 5px; }
    input { width: 100%; height: 40px; padding: 0 12px; border: 1.5px solid var(--border); border-radius: 10px; font-size: 13.5px; background: #FAFAF7; }
    .btn-primary { height: 40px; background: var(--forest); color: var(--white); border: none; border-radius: 10px; font-weight: 600; cursor: pointer; }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted); padding: 11px; border-bottom: 1px solid var(--border); }
    td { padding: 13px 11px; font-size: 13.5px; border-bottom: 1px solid #F1F3EE; }
</style>
@endpush

@section('content')
    <div class="card-box">
        <form action="{{ route('categorias.store') }}" method="POST" class="form-row">
            @csrf
            <div><label>Nombre de Categoría</label><input type="text" name="categoria" placeholder="Ej. Cervezas Importadas" required></div>
            <div><label>Ubicación / Pasillo</label><input type="text" name="ubicacion" placeholder="Ej. Pasillo C - Refrigerador 3"></div>
            <button type="submit" class="btn-primary">+ Agregar Categoría</button>
        </form>
    </div>
    <div class="card-box">
        <table>
            <thead><tr><th>ID</th><th>Categoría</th><th>Ubicación</th></tr></thead>
            <tbody>
                @foreach($categorias as $c)
                    <tr><td>#{{ $c->idCategoria }}</td><td><strong>{{ $c->categoria }}</strong></td><td>{{ $c->ubicacion ?: 'Sin especificar' }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
