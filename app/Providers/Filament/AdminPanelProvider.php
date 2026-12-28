<?php

namespace App\Providers\Filament;

use App\Filament\Pages\EditProfile;
use App\Filament\Pages\Auth\CustomLogin;
use App\Filament\Widgets\PesertaJoinedChart;
use App\Http\Middleware\EnsureEmailIsVerifiedExceptPeserta;
use App\Livewire\StatsOverview;
use Filament\Http\Middleware\Authenticate;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Enums\DatabaseNotificationsPosition;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('dashboard-ujikom')
            ->path('dashboard-ujikom')
            ->login(CustomLogin::class)
            ->databaseNotifications(position: DatabaseNotificationsPosition::Topbar)
            ->databaseNotificationsPolling(null)
            ->emailVerification()
            ->emailVerifiedMiddlewareName(EnsureEmailIsVerifiedExceptPeserta::class)
            ->passwordReset()
            ->authGuard('web')
            ->colors([
                'primary' => Color::Blue,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
                \App\Filament\Peserta\Pages\LihatNilaiSaya::class,
                \App\Filament\Peserta\Pages\PostTestSoalUjikom::class,
                \App\Filament\Peserta\Pages\PresensiSoalPeserta::class,
                \App\Filament\Peserta\Pages\KerjakanPresensiSoal::class,
            ])
            ->widgets([
                AccountWidget::class,
                PesertaJoinedChart::class,
                StatsOverview::class,
            ])
            ->unsavedChangesAlerts()
            ->favicon('/assets/favicon-stg.png')
            ->brandName('Manajemen Uji Kompetensi BNSP')
            ->brandLogo(fn() => view('components.brand'))
            ->brandLogoHeight('auto')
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
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->breadcrumbs(false)
            ->profile(EditProfile::class, true)
            ->unsavedChangesAlerts()
            ->collapsedSidebarWidth('10rem')
            ->globalSearch(false)
            ->authMiddleware([
                Authenticate::class,
            ])
            ->viteTheme('resources/css/filament/dashboard-ujikom/theme.css');
    }
}
