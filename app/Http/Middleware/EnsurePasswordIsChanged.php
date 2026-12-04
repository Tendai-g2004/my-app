<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordIsChanged
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Always allow logout
            if ($request->routeIs('logout')) {
                return $next($request);
            }

            if ($user->must_change_password) {
                // If user must change password and is not on the change-password route, force redirect
                if (!$request->routeIs('password.change', 'password.change.update')) {
                    if ($request->expectsJson()) {
                        return response()->json([
                            'message' => 'First-login password change required.',
                            'requires_password_change' => true,
                        ], 403);
                    }

                    return redirect()->route('password.change')
                        ->with('warning', 'First-Login Security Requirement: You must set a new secure password before accessing SmartGate operations.');
                }
            } else {
                // If requirement is cleared, prevent access to change-password page
                if ($request->routeIs('password.change', 'password.change.update')) {
                    if (!$user->hasAcceptedCurrentTerms()) {
                        return redirect()->route('terms.accept.show');
                    }

                    return redirect()->route('dashboard');
                }
            }
        }

        return $next($request);
    }
}
