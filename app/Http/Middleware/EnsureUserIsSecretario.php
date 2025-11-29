<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSecretario
{
    /**
     * Handle an incoming request.
     *
     * Verifica que el usuario autenticado sea un secretario.
     * Si no es secretario, redirige al dashboard con un mensaje de error.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->isSecretario()) {
            return redirect()->route('dashboard')
                ->with('error', 'No tienes permisos para acceder a esta sección. Solo los secretarios pueden realizar esta acción.');
        }

        return $next($request);
    }
}
