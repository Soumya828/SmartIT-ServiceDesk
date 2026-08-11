<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        // Allow behind proxies using X-Forwarded-Proto
        $isSecure = $request->isSecure() || strtolower($request->header('X-Forwarded-Proto', '')) === 'https';

        if (! $isSecure) {
            return response()->json(['status' => 'error', 'message' => 'API requires HTTPS transport.'], 400);
        }

        return $next($request);
    }
}
