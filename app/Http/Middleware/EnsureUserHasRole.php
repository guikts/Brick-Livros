<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Uso nas rotas: ->middleware('role:bibliotecario')
     */
    public function handle(Request $request, Closure $next, string ...$perfis): Response
    {
        $usuario = $request->user();

        abort_unless(
            $usuario && $usuario->temPerfil(...$perfis),
            403,
            'Você não tem permissão para acessar este recurso.'
        );

        return $next($request);
    }
}
