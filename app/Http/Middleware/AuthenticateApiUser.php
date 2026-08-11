<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthenticateApiUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $authorization = $request->header('Authorization', '');
        $token = str_starts_with($authorization, 'Bearer ') ? substr($authorization, 7) : null;

        if (! $token) {
            return response()->json(['message' => 'Unauthorized. Bearer token required.'], 401);
        }

        $user = User::query()
            ->whereNotNull('api_token')
            ->get()
            ->first(fn (User $user) => Hash::check($token, $user->api_token));

        if (! $user || $user->api_token_expires_at?->isPast()) {
            return response()->json(['message' => 'Unauthorized. Invalid or expired token.'], 401);
        }

        auth()->setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
