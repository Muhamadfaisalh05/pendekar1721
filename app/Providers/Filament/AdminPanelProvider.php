<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\AdminStatsOverview;
use App\Filament\Widgets\BinaanPerAngkatanChart;
use App\Filament\Widgets\DataAnakTerbaruWidget;
use App\Filament\Widgets\PerluTindakanCardWidget;
use App\Http\Middleware\AuthenticatePanel;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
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
            // Navigasi internal panel memakai mode SPA Livewire
            // (`wire:navigate`): CSS/JS tidak diunduh dan dieksekusi ulang
            // setiap pindah halaman, sehingga perpindahan terasa jauh lebih
            // cepat. Panel Absensi native tidak terpengaruh karena bukan
            // bagian dari panel Filament ini.
            ->spa()
            ->brandName('PENDEKAR1721')
            // Token warna & font mengikuti Figma "07 Admin Dashboard · Desktop".
            ->colors([
                'primary' => Color::hex('#0b3765'),
                'danger' => Color::hex('#dc2626'),
            ])
            ->font('Plus Jakarta Sans')
            ->sidebarWidth('16rem')
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '<link rel="stylesheet" href="' . asset('css/admin-figma.css') . '?v=5">',
            )
            ->maxContentWidth('full')
            ->darkMode(false)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->widgets([
                // Urutan tampil diatur oleh `protected static ?int $sort` masing-masing.
                AdminStatsOverview::class,          // sort=1  → stat cards (4 kolom)
                BinaanPerAngkatanChart::class,       // sort=2  → grafik batang (2/3 lebar)
                PerluTindakanCardWidget::class,      // sort=3  → panel kanan (1/3 lebar)
                DataAnakTerbaruWidget::class,        // sort=10 → tabel full-width
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                AuthenticatePanel::class,
            ]);
    }
}
