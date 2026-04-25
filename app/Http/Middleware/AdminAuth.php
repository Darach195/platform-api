<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = $request->user();

        if (!$admin || !$admin instanceof \App\Models\Admin) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if (!$admin->is_active) {
            return response()->json(['error' => 'Account suspended'], 403);
        }

        return $next($request);
    }
}