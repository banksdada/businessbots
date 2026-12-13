<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

/**
 * Admin switch for maintenance modes (global_test.md #8).
 * Backed by the `maintenance_mode` cache key read by
 * App\Http\Middleware\MaintenanceMode. Admins always bypass.
 */
class MaintenancePage extends Page
{
    protected static string $view = 'filament.pages.maintenance';

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationGroup = 'System';

    protected static ?string $title = 'Maintenance mode';

    public string $mode = 'off';

    public ?string $status = null;

    public function mount(): void
    {
        $this->mode = Cache::get('maintenance_mode', 'off');
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user && ((bool) ($user->is_admin ?? false)
            || in_array($user->role ?? '', ['admin', 'supervisor'], true));
    }

    public function setMode(string $mode): void
    {
        abort_unless(static::canAccess(), 403);
        Cache::forever('maintenance_mode', $mode);
        $this->mode = $mode;
        $this->status = "Maintenance mode is now: {$mode}";
    }
}
