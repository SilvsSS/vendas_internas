<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Proteção administrativa inicial baseada em sessão + senha do .env.
// Para produção, substituir por autenticação completa com users/roles (Laravel Sanctum ou Breeze).
class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('admin_authenticated')) {
            return redirect()->guest(route('admin.login'));
        }

        return $next($request);
    }
}
