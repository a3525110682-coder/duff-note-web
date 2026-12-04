<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = Auth::user()->tipoUsuario;
        if (!in_array($userRole, $roles)) {
            return redirect()->route('inicio')->withErrors([
                'error' => "Acceso denegado: tu rol ({$userRole}) no tiene permisos para este módulo."
            ]);
        }

        return $next($request);
    }
}
