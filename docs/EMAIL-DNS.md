# Email DNS — businessbots.com (global_test.md #7)

Sending domain: `businessbots.com` (`MAIL_FROM_ADDRESS=hello@businessbots.com`).
Publish these at the DNS host for businessbots.com. The `<provider>` parts
come from your SMTP provider's dashboard — copy them exactly as shown there;
do not guess them.

## SPF (name: `@`)

```
v=spf1 include:<provider-spf-include> ~all
```

Provider examples (use the one matching your mailer in `config/mail.php`):
SendGrid `include:sendgrid.net` · Mailgun `include:mailgun.org` ·
Amazon SES `include:amazonses.com` · Resend `include:amazonses.com`.
One SPF record only — merge includes if more than one sender exists.

## DKIM (name: `<selector>._domainkey`)

Create the selector in your provider (e.g. `google` / `s1` / `resend`),
then publish exactly the CNAME/TXT it gives you, typically:

```
<selector>._domainkey.businessbots.com.  CNAME  <selector>._domainkey.<provider>. …
```

## DMARC (name: `_dmarc`)

Start in monitoring mode, read reports for 2–4 weeks, then tighten:

```
_dmarc.businessbots.com.  TXT  v=DMARC1; p=none; rua=mailto:dmarc@businessbots.com; fo=1
```

Then: `p=quarantine; pct=25` → `pct=100` → `p=reject`. Never jump straight
to reject — legitimate mail (invoices, forwarded mail) breaks silently.

## Verify

1. Send a test: `php artisan mail:test you@example.com`
2. Open the received message → “Show original” → SPF, DKIM, DMARC must all
   read `PASS` and the `From:` domain must align with the DKIM `d=` domain.
3. Or check a DKIM-signed message at the provider's domain-authentication page.

## Bounces / suppressions (remaining step)

Hard bounces are handled by your provider. To stop re-mailing dead
addresses: enable the provider's bounce webhook → write hard bounces to a
`mail_suppressions` table → check it in `AuthController::sendLoginLink`
and any bulk mailer before sending. Provider webhook setup is account-side;
the table + checks are a small follow-up once the provider is confirmed.

## Uptime check (global_test.md #5)

Laravel ships `/up`. Point UptimeRobot (free) at `https://<domain>/up`
every 5 minutes with an email alert, and also monitor `/` (200).
