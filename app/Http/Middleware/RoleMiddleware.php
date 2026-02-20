<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
           $user = auth()->user();

    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $role = $user->role->role;
    $method = $request->method();

    // VIEW (GET) → everyone allowed
    if ($method === 'GET') {
        return $next($request);
    }

    // CREATE (POST) → admin only
    if ($method === 'POST' && $role === 'admin') {
        return $next($request);
    }

    // EDIT (PUT/PATCH) → admin + editor
    if (in_array($method, ['PUT', 'PATCH']) && in_array($role, ['admin', 'editor'])) {
        return $next($request);
    }

    // DELETE → admin only
    if ($method === 'DELETE' && $role === 'admin') {
        return $next($request);
    }

    return response()->json(['message' => 'Forbidden'], 403);

    }
}
