<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * One-command email verification (global_test.md #7).
 * Usage: php artisan mail:test you@example.com
 */
class SendTestEmail extends Command
{
    protected $signature = 'mail:test {email : Address to send the test email to}';

    protected $description = 'Send a single test email to verify mail delivery end-to-end';

    public function handle(): int
    {
        $to = $this->argument('email');
        $app = config('app.name', 'Laravel');

        Mail::raw(
            "Test email from {$app} (global_test.md #7).\n\n"
            ."If you can read this, SMTP submission works. Next verify SPF/DKIM/DMARC "
            ."alignment in the message headers (see docs/EMAIL-DNS.md).",
            fn ($message) => $message->to($to)->subject("Test email from {$app}")
        );

        $this->info("Test email sent to {$to} via mailer '".config('mail.default')."'.");
        $this->line('Check the inbox (and spam folder). For SPF/DKIM/DMARC proof, open the message → “Show original”.');

        return self::SUCCESS;
    }
}
