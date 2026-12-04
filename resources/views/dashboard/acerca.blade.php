@extends('layouts.app')

@section('header_title', 'Acerca de')
@section('header_subtitle', 'Información del sistema Duff-Note')

@section('content')
    <div style="background:var(--white); border:1px solid var(--border); border-radius:20px; padding:34px; max-width:640px; box-shadow:var(--shadow-sm);">
        <div style="display:flex; align-items:center; gap:14px; margin-bottom:18px;">
            <div style="width:52px; height:52px; background:var(--forest); color:white; border-radius:14px; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:20px;">DN</div>
            <div>
                <h2 style="font-size:22px;">DUFF-NOTE Web Edition</h2>
                <p style="font-size:13.5px; color:var(--text-muted);">Sistema Integral de Inventario y Punto de Venta</p>
            </div>
        </div>
        <p style="font-size:14px; line-height:1.7; color:var(--text-main); margin-bottom:16px;">
            Plataforma diseñada para agilizar el control de existencias, el registro rápido de ventas en mostrador con autocompletado y lectura de códigos, el seguimiento de movimientos de almacén y la administración de proveedores y clientes.
        </p>
        <div style="background:var(--cream); padding:14px 18px; border-radius:12px; font-size:13px; color:var(--forest-dark); font-weight:600;">
            Versión 2.0 &bull; Desarrollado con Laravel & MySQL
        </div>
    </div>
@endsection
