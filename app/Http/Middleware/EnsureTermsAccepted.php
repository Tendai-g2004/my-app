<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTermsAccepted
{
    /**
     * Ensure the authenticated user has accepted the latest Terms and Conditions version.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Always allow logout and password-change flow (enforced prior to terms)
            if ($request->routeIs('logout', 'password.change', 'password.change.update')) {
                return $next($request);
            }

            if (!$user->hasAcceptedCurrentTerms()) {
                if (!$request->routeIs('terms.accept.show', 'terms.accept.store')) {
                    if ($request->expectsJson()) {
                        return response()->json([
                            'message' => 'You must accept the current Terms and Conditions before continuing.',
                            'requires_terms_acceptance' => true,
                        ], 403);
                    }

                    $isUpdate = !is_null($user->terms_accepted_at);
                    $notice = $isUpdate
                        ? 'The SmartGate Terms and Conditions have been updated (Version ' . config('terms.version', '1.0') . '). Please review and accept them to continue.'
                        : 'Please review and accept the SmartGate Terms and Conditions before accessing the dashboard.';

                    return redirect()->route('terms.accept.show')->with('info', $notice);
                }
            } else {
                // Once current version is accepted, redirect away from the mandatory acceptance gate
                if ($request->routeIs('terms.accept.show', 'terms.accept.store')) {
                    return redirect()->route('dashboard');
                }
            }
        }

        return $next($request);
    }
}
