<?php

namespace App\Providers\Filament;

use App\PanelAdmin\Halaman\BerandaAdminPage;
use App\PanelAdmin\LoginAuth\LoginStafPage;
use App\PanelAdmin\LoginAuth\LupaPasswordPinPage;
use App\PanelAdmin\LoginAuth\ResetPasswordPage;
use App\PanelTeknisi\Halaman\PapanBengkelPage;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;
use Filament\View\PanelsRenderHook;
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
            ->login(LoginStafPage::class)
            ->passwordReset(LupaPasswordPinPage::class, ResetPasswordPage::class)
            ->spa()
            ->font('Inter')
            ->brandName('Tokoku Admin')
            ->brandLogo(fn () => view('komponen-panel.logo-brand', ['role' => 'Admin Toko']))
            ->brandLogoHeight('2.4rem')
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth(MaxWidth::SevenExtraLarge)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->colors([
                'primary' => Color::Orange,
                'gray' => Color::Slate,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
            ])
            ->navigationGroups([
                NavigationGroup::make('Bengkel & Servis PC'),
                NavigationGroup::make('Katalog & Rakit PC'),
                NavigationGroup::make('Pengaturan & Akses'),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => view('komponen-panel.style-panel')
            )
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn () => view('komponen-panel.tombol-topbar', ['panelId' => 'admin'])
            )
            ->discoverResources(in: app_path('PanelAdmin/MenuData'), for: 'App\\PanelAdmin\\MenuData')
            ->discoverPages(in: app_path('PanelAdmin/Halaman'), for: 'App\\PanelAdmin\\Halaman')
            ->pages([
                BerandaAdminPage::class,
                PapanBengkelPage::class,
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
            ]);
    }
}
