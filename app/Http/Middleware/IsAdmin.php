<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Si el usuario no está logueado o no es admin,se envia al inicio
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Acceso denegado. Zona exclusiva para administradores de VerdeCafé.');
        }

        return $next($request);
    }
}
