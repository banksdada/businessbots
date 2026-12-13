{{-- OTP challenge shown by the pragmarx/google2fa middleware on the
     Filament panels (global_test.md #3). The middleware handles the POST
     itself; the input name comes from config/google2fa.php (otp_input). --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Two-factor authentication — {{ config('app.name') }}</title>
</head>
<body style="font-family: system-ui, sans-serif; max-width: 24rem; margin: 4rem auto; padding: 0 1rem;">
    <h1>Enter your authenticator code</h1>
    <p>Open your authenticator app and enter the 6-digit code for {{ config('app.name') }}.</p>

    @foreach ($errors->all() as $message)
        <p style="color: #b91c1c;">{{ $message }}</p>
    @endforeach

    <form method="POST">
        @csrf
        <label for="one_time_password">Code</label>
        <input id="one_time_password" name="{{ config('google2fa.otp_input', 'one_time_password') }}"
               type="text" inputmode="numeric" autocomplete="one-time-code" required autofocus
               style="display:block; width:100%; padding:.5rem; margin:.5rem 0 1rem;">
        <button type="submit" style="padding:.5rem 1rem;">Verify and continue</button>
    </form>
</body>
</html>
