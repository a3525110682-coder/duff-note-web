@extends('layouts.app')

@section('header_title', 'Usuarios')
@section('header_subtitle', 'Control de cuentas y roles de acceso')

@push('styles')
<style>
    .card-box { background: var(--white); border: 1px solid var(--border); border-radius: 18px; padding: 22px; box-shadow: var(--shadow-sm); margin-bottom: 22px; }
    .form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; align-items: end; }
    label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 5px; }
    select, input { width: 100%; height: 40px; padding: 0 12px; border: 1.5px solid var(--border); border-radius: 10px; font-size: 13.5px; background: #FAFAF7; }
    .btn-primary { height: 40px; background: var(--forest); color: var(--white); border: none; border-radius: 10px; font-weight: 600; cursor: pointer; }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted); padding: 11px; border-bottom: 1px solid var(--border); }
    td { padding: 13px 11px; font-size: 13.5px; border-bottom: 1px solid #F1F3EE; }
</style>
@endpush

@section('content')
    <div class="card-box">
        <form action="{{ route('usuarios.store') }}" method="POST" class="form-grid">
            @csrf
            <div><label>Nombre</label><input type="text" name="nombre" required></div>
            <div><label>Apellido</label><input type="text" name="apellido"></div>
            <div><label>Correo</label><input type="email" name="correo"></div>
            <div><label>Usuario de Acceso</label><input type="text" name="usuario" required></div>
            <div>
                <label>Rol</label>
                <select name="tipoUsuario" required>
                    <option value="Administrador">Administrador</option>
                    <option value="Cajero">Cajero</option>
                    <option value="Almacenista">Almacenista</option>
                </select>
            </div>
            <div><label>Contraseña</label><input type="password" name="password" required></div>
            <div style="grid-column: span 3;"><button type="submit" class="btn-primary" style="padding:0 24px;">+ Crear Usuario</button></div>
        </form>
    </div>

    <div class="card-box">
        <table>
            <thead><tr><th>Nombre</th><th>Usuario</th><th>Correo</th><th>Rol</th><th>Estado</th></tr></thead>
            <tbody>
                @foreach($usuarios as $u)
                    <tr>
                        <td><strong>{{ $u->nombre }} {{ $u->apellido }}</strong></td>
                        <td>{{ $u->usuario }}</td>
                        <td>{{ $u->correo ?: '-' }}</td>
                        <td>{{ $u->tipoUsuario }}</td>
                        <td><span style="background:#ECFDF5; color:#065F46; padding:3px 10px; border-radius:999px; font-size:12px; font-weight:600;">Activo</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
