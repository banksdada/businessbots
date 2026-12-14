<?php

use App\Http\Controllers\BillingController;
use App\Http\Controllers\ChannelOAuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\ProblemRequestController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\TwoFactorSetupController;
use App\Http\Controllers\VoiceNoteController;
use App\Livewire\Leads\LeadTable;
use App\Livewire\Onboarding\Wizard as OnboardingWizard;
use App\Livewire\Problems\SubmitProblem;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public / marketing routes — plain Blade, no auth required
|--------------------------------------------------------------------------
*/
Route::get('/', [MarketingController::class, 'home'])->name('home');
Route::get('/pricing', [MarketingController::class, 'pricing'])->name('marketing.pricing');
Route::get('/industries/{vertical?}', [MarketingController::class, 'industries'])->name('marketing.industries');
Route::get('/demo', [MarketingController::class, 'demo'])->name('marketing.demo');

// "Email us" as a form, so it works without a mail app on the visitor's device.
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->middleware(['throttle:5,10', 'turnstile'])->name('contact.send');

// Quick guide for new users – simple static HTML page
if (! defined('USAGE_GUIDE_PATH')) {
    define('USAGE_GUIDE_PATH', base_path('usage-guide.html'));
}
Route::get('/getting-started', function () {
    return response()->file(USAGE_GUIDE_PATH);
})->name('getting.started');

// Public, unauthenticated — the "living proof" metrics page from the reference design
Route::get('/live-proof', [MarketingController::class, 'liveProof'])->name('live-proof');

// Legal / compliance — public, no auth required, linked from footer and signup flow
Route::get('/terms', [LegalController::class, 'terms'])->name('legal.terms');

// Insights / blog — public, no auth required
Route::get('/insights', [MarketingController::class, 'insights'])->name('insights.index');
Route::get('/insights/{slug}', [MarketingController::class, 'insight'])->name('insights.show');
Route::get('/privacy', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/cookies', [LegalController::class, 'cookies'])->name('legal.cookies');

// SEO — public, no auth required
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

/*
|--------------------------------------------------------------------------
| Auth routes — Laravel's default controllers (Breeze/Fortify-style)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Onboarding — requires login, but NOT requires an active business yet
| (this is where the business gets created)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/onboarding/{step?}', OnboardingWizard::class)
        ->name('onboarding')
        ->where('step', 'vertical|profile|connect');

    // Channel connect/callback — used by both the onboarding Connect step and
    // "reconnect" actions from Settings once a token expires.
    if (config('features.social')) {
        Route::get('/channels/{platform}/connect', [ChannelOAuthController::class, 'connect'])->name('channels.connect');
        Route::get('/channels/{platform}/callback', [ChannelOAuthController::class, 'callback'])->name('channels.callback');
    }
});

/*
|--------------------------------------------------------------------------
| Billing — Stripe Checkout + billing portal (requires login, not onboarding)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/billing/checkout/{tier}', [BillingController::class, 'checkout'])->name('billing.checkout');
    Route::get('/billing/success', [BillingController::class, 'success'])->name('billing.success');
    Route::get('/billing/portal', [BillingController::class, 'portal'])->name('billing.portal');
});

// Stripe → us. No CSRF, no auth — verified via signature inside Cashier's controller.
// Register STRIPE_WEBHOOK_SECRET in .env and point Stripe's dashboard at this URL.
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handleWebhook'])->name('cashier.webhook');

/*
|--------------------------------------------------------------------------
| Authenticated app — requires login, onboarded business, AND an active
| subscription or trial. Onboarding itself stays outside this gate so a
| brand-new user can finish setup before ever seeing a paywall.
|--------------------------------------------------------------------------
*/
// Admin 2FA enrolment (global_test.md #3) — login required, is_admin enforced in the controller.
Route::middleware('auth')->group(function () {
    Route::get('/2fa/setup', [TwoFactorSetupController::class, 'show'])->name('two-factor.setup');
    Route::post('/2fa/setup', [TwoFactorSetupController::class, 'store'])->name('two-factor.store');
});

Route::middleware(['auth', 'business.onboarded', 'subscribed'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');

    // Client advice portal
    Route::get('/problems/new', SubmitProblem::class)->name('problems.create');
    Route::get('/problems/{problemRequest}', [ProblemRequestController::class, 'show'])->name('problems.show');

    // Voice notes — disabled 2026-10-24. The microphone button was removed
    // from the form, so this endpoint is unreachable. Kept here so re-enabling
    // is one line. Route::post('/voice-notes/transcribe', [VoiceNoteController::class, 'transcribe'])
    //     ->middleware('throttle:10,1')
    //     ->name('voice-notes.transcribe');

    if (config('features.social')) {
        Route::get('/leads', LeadTable::class)->name('leads.index');
    }
});
