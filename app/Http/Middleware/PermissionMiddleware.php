<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $permissions): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Unauthorized.');
        }

        foreach (preg_split('/[|,]/', $permissions, -1, PREG_SPLIT_NO_EMPTY) as $permission) {
            if ($user->hasPermissionTo(trim($permission))) {
                return $next($request);
            }
        }

        abort(403, 'Forbidden.');
    }
}
