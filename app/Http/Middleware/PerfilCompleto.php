<?php

namespace App\Http\Middleware;

use App\Support\Roles;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Obliga a que el usuario haya elegido rol y completado su perfil
 * antes de entrar a las páginas de HanndyJob.
 */
class PerfilCompleto
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $rol = $user->rolHanndy();

        if (! $rol) {
            return redirect()->route('elegir-rol');
        }

        if (! $user->tienePerfil()) {
            return redirect()->route($rol === Roles::TRABAJADOR ? 'perfil.trabajador.create' : 'perfil.empleador.create');
        }

        return $next($request);
    }
}
