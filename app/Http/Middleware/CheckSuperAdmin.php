<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Se o usuário não estiver logado ou não for super_admin, redireciona para o dashboard comum
        if (!Auth::check() || Auth::user()->role !== 'super_admin') {
            return redirect('/dashboard')->with('error', 'Acesso restrito ao Administrador do Sistema.');
        }

        return $next($request);
    }
}
