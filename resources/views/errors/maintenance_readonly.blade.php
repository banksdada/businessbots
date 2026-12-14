<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Read-only for now — {{ config('app.name') }}</title>
    <style>body{font-family:system-ui,sans-serif;max-width:32rem;margin:15vh auto;padding:0 1rem;text-align:center}h1{font-size:1.8rem}</style>
</head>
<body>
    <h1>We're in read-only mode</h1>
    <p>You can browse the site, but changes are paused while we do maintenance. Please try again shortly.</p>
    <p><a href="{{ url('/') }}">Back to the homepage</a></p>
</body>
</html>
