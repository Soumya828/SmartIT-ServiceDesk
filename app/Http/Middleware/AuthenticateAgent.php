<?php

namespace App\Http\Middleware;

use App\Models\Agent;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateAgent
{
    public function handle(Request $request, Closure $next): Response
    {
        $authorization = $request->header('Authorization', '');
        $token = Str::startsWith($authorization, 'Bearer ')
            ? Str::substr($authorization, 7)
            : null;

        $ip = $request->ip();
        $throttleKey = 'agent-auth:' . $ip;

        if (! $token) {
            RateLimiter::hit($throttleKey, 60);
            Log::warning('Agent auth failure: missing token', ['ip' => $ip, 'path' => $request->path()]);
            return response()->json(['status' => 'error', 'message' => 'Bearer token required.'], 401);
        }

        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            Log::warning('Agent auth throttled', ['ip' => $ip]);
            return response()->json(['status' => 'error', 'message' => 'Too many authentication attempts, try later.'], 429);
        }

        // Use HMAC with APP_KEY for token hashing
        $tokenHash = hash_hmac('sha256', $token, config('app.key'));
        $agent = Agent::where('api_token_hash', $tokenHash)->first();

        // Fallback to legacy sha256-only hashes for existing tokens
        if (! $agent) {
            $legacyHash = hash('sha256', $token);
            $agent = Agent::where('api_token_hash', $legacyHash)->first();
        }

        if (! $agent || $agent->trashed()) {
            RateLimiter::hit($throttleKey, 60);
            Log::warning('Agent auth failure: invalid token', ['ip' => $ip, 'token_fragment' => Str::substr($token, 0, 8), 'path' => $request->path()]);
            return response()->json(['status' => 'error', 'message' => 'Invalid agent token.'], 401);
        }

        RateLimiter::clear($throttleKey);
        $request->attributes->set('agent', $agent);

        return $next($request);
    }
}
