<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Unauthorized.');
        }

        if ($user->hasAnyRole(array_map('trim', preg_split('/[|,]/', $roles, -1, PREG_SPLIT_NO_EMPTY)))) {
            return $next($request);
        }

        abort(403, 'Forbidden.');
    }
}
