@extends('layouts.app')

@push('styles')
<style>
    .empresa-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 32px;
        max-width: 680px;
        box-shadow: var(--shadow-sm);
    }
    .form-group { margin-bottom: 18px; }
    label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
    input {
        width: 100%;
        height: 44px;
        padding: 0 14px;
        border: 1.5px solid var(--border);
        border-radius: 12px;
        font-size: 14px;
        background: #FAFAF7;
    }
    .btn-primary {
        height: 46px;
        background: var(--forest);
        color: var(--white);
        border: none;
        border-radius: 12px;
        padding: 0 24px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
    }
</style>
@endpush

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Configuración de la Empresa</h1>
            <p>Datos fiscales y encabezado de tickets del negocio</p>
        </div>
    </div>

    <div class="empresa-card">
        <form action="{{ route('empresa.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>RFC</label>
                <input type="text" name="rfc" value="{{ old('rfc', $empresa->rfc ?? '') }}" maxlength="18" required>
            </div>
            <div class="form-group">
                <label>Nombre Comercial</label>
                <input type="text" name="nombre" value="{{ old('nombre', $empresa->nombre ?? '') }}" maxlength="30" required>
            </div>
            <div class="form-group">
                <label>Slogan</label>
                <input type="text" name="slogan" value="{{ old('slogan', $empresa->slogan ?? '') }}" maxlength="60" required>
            </div>
            <div class="form-group">
                <label>Mensaje al pie del Ticket</label>
                <input type="text" name="mensaje" value="{{ old('mensaje', $empresa->mensaje ?? '') }}" maxlength="50" required>
            </div>
            <button type="submit" class="btn-primary">Guardar Cambios</button>
        </form>
    </div>
@endsection
