<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Something went wrong — {{ config('app.name') }}</title>
    <style>body{font-family:system-ui,sans-serif;max-width:32rem;margin:15vh auto;padding:0 1rem;text-align:center}h1{font-size:3rem;margin:0}</style>
</head>
<body>
    <h1>500</h1>
    <p>Something went wrong on our side. The error has been logged — please try again in a moment.</p>
    <p><a href="{{ url('/') }}">Back to the homepage</a></p>
</body>
</html>
