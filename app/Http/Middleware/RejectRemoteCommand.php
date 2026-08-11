<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RejectRemoteCommand
{
    /**
     * Reject requests that include remote command parameters.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $forbidden = ['command', 'cmd', 'shell', 'exec'];

        foreach ($forbidden as $key) {
            if ($request->has($key)) {
                return response()->json(['status' => 'error', 'message' => 'Remote command execution is not permitted.'], 400);
            }
        }

        return $next($request);
    }
}
