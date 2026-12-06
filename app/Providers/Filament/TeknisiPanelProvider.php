<?php

namespace App\Providers\Filament;

use App\PanelAdmin\LoginAuth\LoginStafPage;
use App\PanelAdmin\LoginAuth\LupaPasswordPinPage;
use App\PanelAdmin\LoginAuth\ResetPasswordPage;
use App\PanelAdmin\MenuData\Bengkel\TiketServisResource;
use App\PanelTeknisi\Halaman\PapanBengkelPage;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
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

class TeknisiPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('teknisi')
            ->path('teknisi')
            ->login(LoginStafPage::class)
            ->passwordReset(LupaPasswordPinPage::class, ResetPasswordPage::class)
            ->spa()
            ->font('Inter')
            ->brandName('Meja Teknisi Tokoku')
            ->brandLogo(fn () => view('komponen-panel.logo-brand', ['role' => 'Bengkel Teknisi']))
            ->brandLogoHeight('2.4rem')
            ->topNavigation()
            ->maxContentWidth(MaxWidth::Full)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->colors([
                'primary' => Color::Orange,
                'gray' => Color::Slate,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => view('komponen-panel.style-panel')
            )
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn () => view('komponen-panel.tombol-topbar', ['panelId' => 'teknisi'])
            )
            ->resources([
                TiketServisResource::class,
            ])
            ->discoverPages(in: app_path('PanelTeknisi/Halaman'), for: 'App\\PanelTeknisi\\Halaman')
            ->pages([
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
