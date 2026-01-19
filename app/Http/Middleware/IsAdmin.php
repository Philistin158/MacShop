<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifie si l'utilisateur est connecté et admin
        if (!auth()->check() || auth()->user()->is_admin != 1) {
            return redirect()->route('shop.index')->with('error', 'Accès refusé.');
        }

        return $next($request);
    }
}
