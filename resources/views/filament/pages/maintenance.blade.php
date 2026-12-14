<x-filament-panels::page>
    <div style="max-width: 36rem;">
        <p>Current mode: <strong>{{ $mode }}</strong></p>
        <p style="opacity:.7;">
            <strong>Off</strong> — site normal.<br>
            <strong>Read-only</strong> — visitors can browse; forms and writes are refused.<br>
            <strong>Down</strong> — everyone except admins sees a friendly holding page.
            Admins can always sign in and use the panels.
        </p>

        @if ($status)
            <p style="color: #166534;">{{ $status }}</p>
        @endif

        <div style="display:flex; gap:.5rem; flex-wrap:wrap;">
            <x-filament::button wire:click="setMode('off')" color="gray">Turn off</x-filament::button>
            <x-filament::button wire:click="setMode('readonly')" color="warning">Read-only</x-filament::button>
            <x-filament::button wire:click="setMode('down')" color="danger">Close the site</x-filament::button>
        </div>
    </div>
</x-filament-panels::page>
