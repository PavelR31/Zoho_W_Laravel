<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ZohoConnect
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar si tenemos el refresh token configurado
        if (!env('ZOHO_REFRESH_TOKEN')) {
            return response()->json([
                'error' => 'Token No configurado',
                'action' => 'Revisar .env'
            ], 500);
        }

        return $next($request);
    }
}
