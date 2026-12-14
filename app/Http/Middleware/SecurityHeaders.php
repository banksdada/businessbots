<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Security headers on every response (global_test.md #4).
 *
 * CSP ships as Report-Only until you have watched reports and flipped
 * CSP_ENFORCE=1 — Filament/Livewire/Stripe need inline script/style,
 * so the policy allows 'unsafe-inline'/'unsafe-eval' under 'self'.
 * Tighten once a real CSP violation report stream is in place.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(self), geolocation=()',
        ];

        if ($request->secure()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        }

        $csp = "default-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'self'; "
            ."form-action 'self'; img-src 'self' data: blob:; style-src 'self' 'unsafe-inline'; "
            ."script-src 'self' 'unsafe-inline' 'unsafe-eval'; font-src 'self' data:; connect-src 'self'";
        $headers[env('CSP_ENFORCE') ? 'Content-Security-Policy' : 'Content-Security-Policy-Report-Only'] = $csp;

        foreach ($headers as $name => $value) {
            $response->headers->set($name, $value);
        }

        return $response;
    }
}
