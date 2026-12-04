@extends('layouts.app')

@section('header_title', 'Clientes')
@section('header_subtitle', 'Directorio de clientes y facturación')

@push('styles')
<style>
    .card-box { background: var(--white); border: 1px solid var(--border); border-radius: 18px; padding: 22px; box-shadow: var(--shadow-sm); margin-bottom: 22px; }
    .form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; align-items: end; }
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
        <form action="{{ route('clientes.store') }}" method="POST" class="form-grid">
            @csrf
            <div><label>Nombre</label><input type="text" name="nombre" required></div>
            <div><label>Apellido / Razón</label><input type="text" name="apellido"></div>
            <div><label>RFC / Documento</label><input type="text" name="documento"></div>
            <div><label>Teléfono</label><input type="text" name="telefono" required></div>
            <div><label>Correo</label><input type="email" name="correo"></div>
            <div><button type="submit" class="btn-primary" style="width:100%;">+ Registrar Cliente</button></div>
        </form>
    </div>
    <div class="card-box">
        <table>
            <thead><tr><th>Nombre</th><th>RFC / Doc</th><th>Teléfono</th><th>Correo</th><th>Dirección</th></tr></thead>
            <tbody>
                @foreach($clientes as $cli)
                    <tr>
                        <td><strong>{{ $cli->nombre }} {{ $cli->apellido }}</strong></td>
                        <td>{{ $cli->documento ?: '-' }}</td>
                        <td>{{ $cli->telefono }}</td>
                        <td>{{ $cli->correo ?: '-' }}</td>
                        <td>{{ $cli->direccion ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
