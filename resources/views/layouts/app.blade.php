<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duff-Note — Sistema de Inventario</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --forest: #4A5D4C;
            --forest-dark: #374739;
            --sage: #85AA89;
            --sage-light: #A5C3A8;
            --sage-bg: rgba(133, 170, 137, 0.16);
            --cream: #F7F6ED;
            --white: #FFFFFF;
            --text-main: #1D241E;
            --text-muted: #5C685E;
            --border: #E0E3DA;
            --shadow-sm: 0 2px 8px rgba(74, 93, 76, 0.06);
            --shadow-md: 0 10px 28px rgba(74, 93, 76, 0.09);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body {
            display: flex;
            min-height: 100vh;
            width: 100vw;
            background-color: var(--cream);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* Sidebar con los 10 enlaces exactos */
        .sidebar {
            width: 255px;
            min-width: 255px;
            background: linear-gradient(180deg, var(--sage) 0%, #769C7A 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 22px 16px;
            border-right: 1px solid rgba(74, 93, 76, 0.2);
        }
        .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 10px 18px 10px;
            border-bottom: 1px solid rgba(29, 36, 30, 0.12);
            margin-bottom: 14px;
        }
        .brand-icon {
            width: 38px;
            height: 38px;
            background: var(--forest);
            color: var(--cream);
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .brand-title { font-size: 19px; font-weight: 700; color: var(--text-main); }
        .brand-sub { font-size: 11px; font-weight: 600; color: var(--forest-dark); }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .nav-links a {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--text-main);
            font-size: 13.5px;
            font-weight: 600;
            padding: 9px 14px;
            border-radius: 10px;
            transition: all 0.18s ease;
        }
        .nav-links a:hover {
            background-color: rgba(255, 255, 255, 0.35);
            transform: translateX(2px);
        }
        .nav-links a.active {
            background-color: var(--forest);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(74, 93, 76, 0.25);
        }

        .user-card {
            background: rgba(247, 246, 237, 0.9);
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid rgba(74, 93, 76, 0.15);
            margin-top: 14px;
        }
        .user-info { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--forest);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
        }
        .user-name { font-size: 13px; font-weight: 700; color: var(--text-main); }
        .user-role {
            display: inline-block;
            font-size: 10.5px;
            font-weight: 600;
            color: var(--forest);
            background: var(--sage-bg);
            padding: 2px 8px;
            border-radius: 999px;
        }
        .btn-logout {
            width: 100%;
            padding: 8px 10px;
            background: #DC2626;
            color: var(--white);
            border: none;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .btn-logout:hover { background: #B91C1C; }

        /* Contenedor Principal */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .top-banner {
            background: var(--forest);
            color: var(--white);
            padding: 18px 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .top-banner h1 { font-size: 22px; font-weight: 700; }
        .top-banner p { font-size: 12.5px; color: rgba(255,255,255,0.78); margin-top: 2px; }
        .user-pill {
            background: var(--white);
            color: var(--text-main);
            padding: 7px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .content-body {
            padding: 28px 36px;
            flex: 1;
        }

        .alert {
            padding: 13px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; }
        .alert-error { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="brand-header">
                <div class="brand-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                </div>
                <div>
                    <div class="brand-title">DUFF-NOTE</div>
                    <div class="brand-sub">Sistema de Inventario</div>
                </div>
            </div>

            <nav class="nav-links">
                <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'active' : '' }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    <span>Inicio</span>
                </a>
                <a href="{{ route('ventas.index') }}" class="{{ request()->routeIs('ventas.*') ? 'active' : '' }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    <span>Ventas</span>
                </a>
                <a href="{{ route('productos.index') }}" class="{{ request()->routeIs('productos.*') ? 'active' : '' }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                    <span>Productos</span>
                </a>
                <a href="{{ route('categorias.index') }}" class="{{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    <span>Categorías</span>
                </a>
                <a href="{{ route('clientes.index') }}" class="{{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span>Clientes</span>
                </a>
                <a href="{{ route('proveedores.index') }}" class="{{ request()->routeIs('proveedores.*') ? 'active' : '' }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                    <span>Proveedores</span>
                </a>
                <a href="{{ route('movimientos.index') }}" class="{{ request()->routeIs('movimientos.*') ? 'active' : '' }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
                    <span>Movimientos</span>
                </a>
                <a href="{{ route('usuarios.index') }}" class="{{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Usuarios</span>
                </a>
                <a href="{{ route('reportes.index') }}" class="{{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span>Reportes</span>
                </a>
                <a href="{{ route('acerca.index') }}" class="{{ request()->routeIs('acerca.*') ? 'active' : '' }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span>Acerca de</span>
                </a>
            </nav>
        </div>

        <div class="user-card">
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->nombre, 0, 1)) }}</div>
                <div>
                    <div class="user-name">{{ Auth::user()->nombre }} {{ Auth::user()->apellido }}</div>
                    <span class="user-role">{{ Auth::user()->tipoUsuario }}</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span>Cerrar Sesión</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main-wrapper">
        <header class="top-banner">
            <div>
                <h1>@yield('header_title', 'Duff-Note')</h1>
                <p>@yield('header_subtitle', 'Control de Inventario y Punto de Venta')</p>
            </div>
            <div class="user-pill">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#4A5D4C" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span>{{ Auth::user()->nombre }} {{ Auth::user()->apellido }}</span>
            </div>
        </header>

        <div class="content-body">
            @if(session('success'))
                <div class="alert alert-success">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div>
                        @foreach($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
    @stack('scripts')
</body>
</html>
