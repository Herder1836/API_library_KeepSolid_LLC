<?php

namespace App\Http\Middleware;

use Closure;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role)
    {
        $user = auth()->user();

        if (!$user) return response()->json(['error'=>'Unauthorized'],401);
        if ($user->role !== $role) return response()->json(['error'=>'Forbidden'],403);

        return $next($request);
    }
}
