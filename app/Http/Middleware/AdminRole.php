<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminRole
{
    public function handle(Request $request, Closure $next, string $role = null)
    {
        $user = auth('admin')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        if ($role && $user->role !== $role) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden: requires ' . $role . ' role'
            ], 403);
        }

        return $next($request);
    }
}
