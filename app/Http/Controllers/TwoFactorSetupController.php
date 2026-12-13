<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Admin 2FA enrolment (global_test.md #3).
 *
 * Only is_admin users may enrol. The pending secret lives in the session
 * until a correct code is submitted; the pragmarx middleware on the
 * Filament panels then challenges this user on every panel request
 * until a valid OTP is entered.
 */
class TwoFactorSetupController extends Controller
{
    public function show(Request $request)
    {
        $this->guardAdmin($request);

        $user = $request->user();
        if (! empty($user->google2fa_secret)) {
            return view('auth.two-factor-setup', [
                'enrolled' => true,
                'qr' => null,
                'secret' => null,
            ]);
        }

        $google2fa = app('pragmarx.google2fa');
        $secret = session('2fa_pending_secret') ?: $google2fa->generateSecretKey();
        session(['2fa_pending_secret' => $secret]);

        $qr = null;
        if (method_exists($google2fa, 'getQRCodeInline')) {
            $qr = $google2fa->getQRCodeInline(config('app.name'), $user->email, $secret);
        }

        return view('auth.two-factor-setup', [
            'enrolled' => false,
            'qr' => $qr,
            'secret' => $secret,
        ]);
    }

    public function store(Request $request)
    {
        $this->guardAdmin($request);

        $request->validate(['code' => 'required', 'string']);

        $secret = session('2fa_pending_secret');
        $google2fa = app('pragmarx.google2fa');
        $valid = $secret && (
            method_exists($google2fa, 'verifyGoogle2FA')
                ? $google2fa->verifyGoogle2FA($secret, $request->input('code'))
                : $google2fa->verifyKey($secret, $request->input('code'))
        );

        if (! $valid) {
            return back()->withErrors([
                'code' => 'That code did not match. Scan the QR code again and enter the latest 6-digit code.',
            ]);
        }

        $request->user()->forceFill(['google2fa_secret' => $secret])->save();
        session()->forget('2fa_pending_secret');

        return redirect()->route('two-factor.setup')
            ->with('status', 'Two-factor authentication is now on for your admin account.');
    }

    protected function guardAdmin(Request $request): void
    {
        abort_unless($request->user()?->is_admin, 403, '2FA enrolment is for admin accounts.');
    }
}
