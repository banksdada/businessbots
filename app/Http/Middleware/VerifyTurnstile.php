<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cloudflare Turnstile check for public forms (global_test.md #4).
 *
 * No-op until TURNSTILE_SECRET_KEY is set, so deploying this code never
 * breaks a form. Set both TURNSTILE_SITE_KEY (blade widget) and
 * TURNSTILE_SECRET_KEY (this check) to turn it on.
 */
class VerifyTurnstile
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = config('services.turnstile.secret_key');
        if (! $secret) {
            return $next($request);
        }

        $token = (string) $request->input('cf-turnstile-response', '');
        $failed = static function () use ($request) {
            return back()
                ->withErrors(['turnstile' => 'Please complete the bot check and try again.'])
                ->withInput($request->except('cf-turnstile-response'));
        };

        if ($token === '') {
            return $failed();
        }

        $response = Http::asForm()->post(
            'https://challenges.cloudflare.com/turnstile/v0/siteverify',
            ['secret' => $secret, 'response' => $token, 'remoteip' => $request->ip()]
        );

        if (! $response->successful() || $response->json('success') !== true) {
            Log::warning('[ALERT] Turnstile verification failed', [
                'ip' => $request->ip(),
                'path' => $request->path(),
                'cloudflare_errors' => $response->json('error-codes'),
            ]);

            return $failed();
        }

        return $next($request);
    }
}
