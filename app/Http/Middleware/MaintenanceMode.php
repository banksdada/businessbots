<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin-switchable maintenance modes (global_test.md #8).
 *
 * Mode is the cache key `maintenance_mode`: off | readonly | down,
 * switched from the Filament Maintenance page (or Cache::forever).
 *  - down:     friendly 503 page for everyone except admins
 *  - readonly: reads pass; writes from non-admins get the 503 page
 * Admins (is_admin / admin / supervisor roles) always pass, and guests
 * can always reach the login paths so admins can sign in.
 */
class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        $mode = Cache::get('maintenance_mode', 'off');
        if ($mode === 'off' || $request->is('up')) {
            return $next($request);
        }

        $user = $request->user();
        $isAdmin = $user && ((bool) ($user->is_admin ?? false)
            || in_array($user->role ?? '', ['admin', 'supervisor'], true));
        if ($isAdmin) {
            return $next($request);
        }

        if (! $user && $request->is(
            'login', 'login/*', 'register*', 'sign-in-link*', 'signup*', 'magic/*', '*/login'
        )) {
            return $next($request); // admins must be able to sign in
        }

        if ($mode === 'down') {
            return response()->view('errors.maintenance', [], 503);
        }

        if ($mode === 'readonly' && ! $request->isMethodSafe()) {
            return response()->view('errors.maintenance_readonly', [], 503);
        }

        return $next($request);
    }
}
