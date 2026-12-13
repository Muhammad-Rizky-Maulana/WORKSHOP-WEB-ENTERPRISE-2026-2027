<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\AdminOverview;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Support\HtmlString;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PanelPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('panel')
            ->path('panel')

            ->viteTheme('resources/css/filament/panel/theme.css')

            ->brandName('BrewPoint')
            ->darkMode(false)

            ->colors([
                'primary' => Color::hex('#A8754F'),
                'gray' => Color::hex('#79685C'),
                'success' => Color::hex('#477A58'),
                'warning' => Color::hex('#C18A43'),
                'danger' => Color::hex('#B94D42'),
            ])

            ->login()

            // Link registrasi pelanggan yang sudah ada
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): HtmlString => new HtmlString(
                    '<div class="bp-register">
                        <div class="bp-register-divider">
                            <span>BARU DI BREWPOINT?</span>
                        </div>

                        <a href="' . e(route('register.page')) . '" class="bp-register-button">
                            <span>Buat Akun Pelanggan</span>
                            <span class="bp-register-arrow">→</span>
                        </a>

                        <p>
                            Daftar sebagai pelanggan dan nikmati kemudahan
                            pemesanan menu BrewPoint.
                        </p>
                    </div>'
                )
            )

            // Navigasi berdasarkan role
            ->navigationItems([

                NavigationItem::make('Dashboard Utama')
                    ->icon('heroicon-o-home')
                    ->url(fn (): string => route('admin.dashboard'))
                    ->group('Menu Utama')
                    ->sort(1)
                    ->visible(
                        fn (): bool => in_array(
                            auth()->user()?->role,
                            ['admin', 'pemilik', 'kasir'],
                            true
                        )
                    ),

                NavigationItem::make('Produk')
                    ->icon('heroicon-o-cube')
                    ->url(fn (): string => route('admin.products.index'))
                    ->group('Manajemen')
                    ->sort(2)
                    ->visible(
                        fn (): bool => auth()->user()?->role === 'admin'
                    ),

                NavigationItem::make('Pelanggan')
                    ->icon('heroicon-o-users')
                    ->url(fn (): string => route('admin.customers.index'))
                    ->group('Manajemen')
                    ->sort(3)
                    ->visible(
                        fn (): bool => auth()->user()?->role === 'admin'
                    ),

                NavigationItem::make('Pesanan')
                    ->icon('heroicon-o-shopping-bag')
                    ->url(fn (): string => route('admin.orders.index'))
                    ->group('Transaksi')
                    ->sort(4)
                    ->visible(
                        fn (): bool => in_array(
                            auth()->user()?->role,
                            ['admin', 'kasir'],
                            true
                        )
                    ),

                NavigationItem::make('Laporan')
                    ->icon('heroicon-o-chart-bar')
                    ->url(fn (): string => route('admin.reports.index'))
                    ->group('Transaksi')
                    ->sort(5)
                    ->visible(
                        fn (): bool => in_array(
                            auth()->user()?->role,
                            ['admin', 'pemilik'],
                            true
                        )
                    ),
            ])

            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\\Filament\\Resources'
            )

            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\\Filament\\Pages'
            )

            ->pages([
                Dashboard::class,
            ])

            ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\\Filament\\Widgets'
            )

            ->widgets([
                AccountWidget::class,
                AdminOverview::class,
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
                Authenticate::class,
            ]);
    }
}
