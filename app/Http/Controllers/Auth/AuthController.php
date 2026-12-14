<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\LoginLinkMail;
use App\Models\LoginToken;
use App\Models\User;
use App\Services\Crm\CrmCaptureService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    /**
     * Send a one-time login link to the email. Works for both sign-in and
     * sign-up: if the email doesn't exist yet, we create the account first
     * (with a random, unusable password) and then send the link.
     */
    public function sendLoginLink(Request $request)
    {
        $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $email = strtolower($request->email);

        // Abuse guards on this cost endpoint (global_test.md #1/#3): a
        // 10-minute per-email cooldown, a per-IP burst limit, and a daily
        // send cap that hard-stops. When limited we still show the neutral
        // "sent" page so the endpoint cannot be used to enumerate accounts.
        $dailyKey = 'login-link:daily:'.now()->toDateString();
        $dailyCap = (int) env('LOGIN_LINK_DAILY_CAP', 500);
        if ((int) Cache::get($dailyKey, 0) >= $dailyCap) {
            Log::error('[ALERT] login-link daily cap reached', ['cap' => $dailyCap]);
            return redirect()->route('login.sent', ['email' => $email]);
        }
        $emailKey = 'login-link:email:'.sha1($email);
        $ipKey = 'login-link:ip:'.$request->ip();
        if (Cache::has($emailKey) || RateLimiter::tooManyAttempts($ipKey, 10)) {
            return redirect()->route('login.sent', ['email' => $email]);
        }
        RateLimiter::hit($ipKey, 600);
        Cache::put($emailKey, 1, now()->addMinutes(10));
        // NOTE: Cache::expire() is not available on every store (array in
        // tests) — get+put with TTL works everywhere. Small race is fine
        // for a daily cap.
        $sentToday = (int) Cache::get($dailyKey, 0) + 1;
        Cache::put($dailyKey, $sentToday, now()->endOfDay());

        $user = User::where('email', $email)->first();

        if (! $user) {
            $user = User::create([
                'name' => trim((string) $request->input('name')) ?: $this->nameFromEmail($email),
                'email' => $email,
                'password' => bin2hex(random_bytes(16)),
            ]);
        }

        $token = LoginToken::issueFor($user);

        $url = route('login.verify', [
            'token' => $token->token,
        ]);

        Mail::to($user->email)->send(new LoginLinkMail($url));

        return redirect()->route('login.sent', ['email' => $user->email]);
    }

    /**
     * Log the user in from a valid, unused, unexpired token.
     */
    public function verify(Request $request, string $token, CrmCaptureService $crm)
    {
        $loginToken = LoginToken::where('token', $token)->first();

        if (! $loginToken || ! $loginToken->isValid()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'That login link is invalid or has expired. Request a new one.']);
        }

        $loginToken->consume();

        Auth::login($loginToken->user);
        $request->session()->regenerate();

        $crm->capture($loginToken->user);

        return redirect()->intended(route('onboarding'));
    }

    public function sent(Request $request)
    {
        return view('auth.sent', [
            'email' => $request->query('email'),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function nameFromEmail(string $email): string
    {
        $name = strstr($email, '@', true) ?: 'there';

        return implode(' ', array_map('ucfirst', preg_split('/[._-]+/', $name) ?: []));
    }
}