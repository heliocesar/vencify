<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckSubscription
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();

        if ($user->role === 'super_admin') {
            return $next($request);
        }

        if ($request->routeIs('subscription.expired') || $request->is('logout*')) {
            return $next($request);
        }

        $office = $user->office;

        if (!$office || !$office->is_active || ($office->expires_at && \Carbon\Carbon::parse($office->expires_at)->isPast())) {
            return redirect()->route('subscription.expired');
        }

        return $next($request);
    }
}