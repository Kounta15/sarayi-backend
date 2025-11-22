<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $roles = '')
    {
        $user = $request->user();
        if (!$user) abort(401);

        $allowed = collect(explode('|', $roles))
                    ->map(fn($r) => strtoupper(trim($r)))
                    ->filter();

        if ($allowed->isNotEmpty() && ! $allowed->contains(strtoupper($user->role))) {
            abort(403, 'Accès refusé');
        }

        return $next($request);
    }
}
