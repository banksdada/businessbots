<?php

namespace App\Providers\Filament;

use App\Filament\Resources\LeadResource;
use App\Filament\Resources\BusinessResource;
use App\Models\Business;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')

            // --- Multi-tenancy: every resource below is automatically scoped to
            // whichever Business is currently selected in the tenant switcher.
            // Filament resolves this via each model's `business()` relationship —
            // no manual ->where('business_id', ...) needed in resource queries.
            ->tenant(Business::class, ownershipRelationship: 'business')
            ->tenantMenu(true)

            ->resources([
                LeadResource::class,
                BusinessResource::class,
            ])

            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                // Global_test #3: challenge enrolled admins with TOTP.
                \PragmaRX\Google2FALaravel\Middleware::class,
            ]);
    }
}
