<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>We'll be right back — {{ config('app.name') }}</title>
    <style>body{font-family:system-ui,sans-serif;max-width:32rem;margin:15vh auto;padding:0 1rem;text-align:center}h1{font-size:1.8rem}</style>
</head>
<body>
    <h1>We're doing a bit of maintenance</h1>
    <p>The site is briefly closed while we work on it. Please check back shortly — sorry for the interruption.</p>
    <p style="opacity:.6;font-size:.9rem">Admins: <a href="{{ url('/admin/login') }}">sign in</a></p>
</body>
</html>
