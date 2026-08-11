<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuditAdminActions
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $user = Auth::user();
        if ($user && $user->hasAnyRole(['Super Admin', 'Administrator'])) {
            if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
                // avoid logging sensitive fields
                $payload = $request->except(['password', 'password_confirmation']);

                AuditLog::create([
                    'user_id' => $user->id,
                    'action' => $request->method(),
                    'route' => $request->path(),
                    'method' => $request->method(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->header('User-Agent', null),
                    'payload' => json_encode($payload),
                ]);
            }
        }

        return $response;
    }
}
