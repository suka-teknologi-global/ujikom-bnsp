<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Spatie roles: admin, super_admin, asesor
        if (auth()->check() && auth()->user()->hasAnyRole(['admin', 'super_admin', 'asesor'])) {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}
