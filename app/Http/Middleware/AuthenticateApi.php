<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApi
{
    /**
     * Protect sensitive API endpoints against unauthorized access.
     *
     * Allows access if:
     * 1. The user has an active authenticated web session (e.g. from the dashboard/browser), OR
     * 2. The request carries a valid API key in X-API-KEY header or Bearer authorization token.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Check web session authentication
        if (Auth::guard('web')->check()) {
            return $next($request);
        }

        // 2. Check X-API-KEY header or Bearer token
        $configuredApiKey = config('services.smartgate.api_key', env('SMARTGATE_API_KEY'));
        $providedKey = $request->header('X-API-KEY') ?: $request->bearerToken();

        if (!empty($configuredApiKey) && !empty($providedKey) && hash_equals($configuredApiKey, $providedKey)) {
            return $next($request);
        }

        // 3. Deny unauthenticated access
        return response()->json([
            'message' => 'Unauthenticated. Protected SmartGate API endpoint requires an active session or valid X-API-KEY header.',
            'status' => 401,
        ], 401);
    }
}
