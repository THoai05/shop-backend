<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Cho phép OPTIONS preflight bypass
        if ($request->getMethod() === 'OPTIONS') {
            return $next($request);
        }

        // Kiểm tra user theo guard api hoặc web
        $user = $request->user(); // default guard
        if (!$user || $user->role !== $role) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return $next($request);
    }
}
