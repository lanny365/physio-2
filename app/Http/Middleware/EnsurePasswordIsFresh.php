<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePasswordIsFresh
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || $user->isPasswordExpiryExempt()) {
            return $next($request);
        }

        if (!$user->hasPasswordExpired()) {
            return $next($request);
        }

        if ($request->routeIs('password.edit', 'password.update', 'password.manager', 'password.manager.update', 'logout')) {
            return $next($request);
        }

        return redirect()
            ->route('password.manager')
            ->with('warning', 'Your password has expired. Please change it to continue.');
    }
}

