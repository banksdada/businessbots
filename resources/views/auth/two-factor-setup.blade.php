{{-- Admin 2FA enrolment (global_test.md #3). Standalone utility page. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Two-factor authentication — {{ config('app.name') }}</title>
</head>
<body style="font-family: system-ui, sans-serif; max-width: 28rem; margin: 4rem auto; padding: 0 1rem;">
    <h1>Two-factor authentication</h1>

    @if (session('status'))
        <p style="color: #166534;">{{ session('status') }}</p>
    @endif

    @if ($enrolled)
        <p>Two-factor authentication is <strong>on</strong> for your admin account.
           You will be asked for an authenticator code whenever you open the admin panels.</p>
    @else
        <p>1. Scan this QR code with your authenticator app (or enter the secret manually):</p>
        @if ($qr)
            <div>{!! $qr !!}</div>
        @endif
        <p><code>{{ $secret }}</code></p>
        <p>2. Enter the 6-digit code to confirm:</p>

        @foreach ($errors->all() as $message)
            <p style="color: #b91c1c;">{{ $message }}</p>
        @endforeach

        <form method="POST" action="{{ route('two-factor.store') }}">
            @csrf
            <input name="code" type="text" inputmode="numeric" autocomplete="one-time-code" required autofocus
                   style="display:block; width:100%; padding:.5rem; margin:.5rem 0 1rem;">
            <button type="submit" style="padding:.5rem 1rem;">Turn on two-factor authentication</button>
        </form>
    @endif
</body>
</html>
