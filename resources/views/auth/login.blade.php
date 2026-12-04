<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — Duff-Note</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --forest: #4A5D4C;
            --forest-hover: #3B4B3D;
            --sage: #85AA89;
            --sage-soft: rgba(133, 170, 137, 0.16);
            --cream: #F7F6ED;
            --white: #FFFFFF;
            --text-main: #1F2620;
            --text-muted: #5F6B61;
            --border: #DCE0D8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            width: 100vw;
            display: flex;
            background-color: var(--cream);
            color: var(--text-main);
            overflow-x: hidden;
        }
        .brand-side {
            flex: 1;
            background: linear-gradient(145deg, var(--forest) 0%, #374739 100%);
            color: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 56px;
        }
        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.1);
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
            width: fit-content;
        }
        .brand-center { max-width: 440px; }
        .brand-logo-box {
            width: 64px;
            height: 64px;
            background: var(--sage);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 28px;
            color: var(--forest);
            box-shadow: 0 12px 24px rgba(0,0,0,0.18);
        }
        .brand-center h1 { font-size: 42px; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 14px; }
        .brand-center p { font-size: 16px; line-height: 1.6; color: rgba(255,255,255,0.8); }
        .brand-footer { font-size: 13px; color: rgba(255,255,255,0.55); }

        .form-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background-color: var(--cream);
        }
        .login-card {
            width: 100%;
            max-width: 410px;
            background: var(--white);
            padding: 44px 40px;
            border-radius: 24px;
            box-shadow: 0 20px 45px rgba(74, 93, 76, 0.08);
            border: 1px solid var(--border);
        }
        .login-header { margin-bottom: 30px; }
        .login-header h2 { font-size: 26px; font-weight: 700; color: var(--text-main); margin-bottom: 6px; }
        .login-header p { font-size: 14px; color: var(--text-muted); }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: 600; color: var(--text-main); margin-bottom: 8px; }
        .input-wrapper { position: relative; display: flex; align-items: center; }
        .input-icon { position: absolute; left: 14px; color: var(--text-muted); pointer-events: none; display: flex; }
        input {
            width: 100%;
            height: 46px;
            padding: 0 44px 0 42px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            color: var(--text-main);
            background: #FAFAF7;
            transition: all 0.2s ease;
        }
        input:focus {
            outline: none;
            border-color: var(--forest);
            background: var(--white);
            box-shadow: 0 0 0 4px var(--sage-soft);
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }
        .toggle-password:hover { color: var(--forest); background: var(--sage-soft); }
        .btn-submit {
            width: 100%;
            height: 48px;
            margin-top: 8px;
            background-color: var(--forest);
            color: var(--white);
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 8px 20px rgba(74, 93, 76, 0.22);
        }
        .btn-submit:hover { background-color: var(--forest-hover); transform: translateY(-1px); }
        .error-alert {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #B91C1C;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        @media (max-width: 860px) { .brand-side { display: none; } }
    </style>
</head>
<body>
    <div class="brand-side">
        <div class="brand-badge">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            Sistema Punto de Venta & Inventario
        </div>
        <div class="brand-center">
            <div class="brand-logo-box">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </div>
            <h1>DUFF-NOTE</h1>
            <p>Control de inventario, punto de venta ágil, gestión de proveedores, clientes y reportes operativos en un solo lugar.</p>
        </div>
        <div class="brand-footer">Duff-Note Web Edition &bull; Sistema de Inventario</div>
    </div>

    <div class="form-side">
        <div class="login-card">
            <div class="login-header">
                <h2>Iniciar Sesión</h2>
                <p>Ingresa tu usuario y contraseña para continuar</p>
            </div>

            @if($errors->any())
                <div class="error-alert">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" autocomplete="off">
                @csrf
                <div class="form-group">
                    <label for="login">Usuario o Correo</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <input type="text" id="login" name="login" placeholder="Ingresa tu usuario" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>
                        <button type="button" class="toggle-password" onclick="togglePass()" title="Mostrar / Ocultar contraseña">
                            <svg id="eyeOpen" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg id="eyeClosed" style="display:none;" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <span>Ingresar al Sistema</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </form>
        </div>
    </div>

    <script>
        function togglePass() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');
            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.style.display = 'none';
                eyeClosed.style.display = 'block';
            } else {
                input.type = 'password';
                eyeOpen.style.display = 'block';
                eyeClosed.style.display = 'none';
            }
        }
    </script>
</body>
</html>
