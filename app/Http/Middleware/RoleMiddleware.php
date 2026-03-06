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
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->user() || !$request->user()->role) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated or no role assigned.'
            ], 401);
        }

        $userRoleName = $request->user()->role->name;

        if (!in_array($userRoleName, $roles)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access. Required roles: ' . implode(', ', $roles)
            ], 403);
        }

        return $next($request);
    }
}
