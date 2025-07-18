<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureClientIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $client = Auth::guard('client')->user();

        // Se não há cliente autenticado, deixa passar (será capturado pelo auth:client)
        if (!$client) {
            return $next($request);
        }

        // Verifica se o cliente está ativo usando o método canLogin
        if (!$client->canLogin()) {
            Auth::guard('client')->logout();
            
            return redirect()->route('login')
                ->withErrors(['email' => $client->getLoginErrorMessage()]);
        }

        return $next($request);
    }
}
