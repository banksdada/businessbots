{{-- Cloudflare Turnstile widget (global_test.md #4). Renders only when
     TURNSTILE_SITE_KEY is set; VerifyTurnstile middleware enforces it
     server-side when TURNSTILE_SECRET_KEY is set. --}}
@if (config('services.turnstile.site_key'))
    <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" style="margin:1rem 0;"></div>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @error('turnstile')
        <p style="color:#b91c1c;">{{ $message }}</p>
    @enderror
@endif
