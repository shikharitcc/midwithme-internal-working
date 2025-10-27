<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\EngagementRateStatsOverview;
use App\Filament\Widgets\FirstInteractionStatsOverview;
use App\Filament\Widgets\MatchingRateStatsOverview;
use App\Filament\Widgets\SignUpStatsOverview;
use Appetiser\Admin\Filament\Pages\AdminProfile;
use Appetiser\Admin\Filament\Pages\Dashboard;
use Appetiser\Admin\Filament\Widgets\StudentWidget;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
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
            ->login()
            ->when(
                value: config('appetiser.admin.filament.use_subdomain'),
                callback: fn (Panel $panel) => $panel->domain(config('app.cms_url')),
                default: fn (Panel $panel) => $panel->path('admin')
            )
            ->colors([
                'primary' => Color::Amber,
            ])
            ->darkMode(false)
            ->defaultThemeMode(ThemeMode::Light)
            ->profile(AdminProfile::class, false)
            ->passwordReset()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\\Filament\\Clusters')
            ->discoverResources(
                in: base_path('modules/AdminModule/src/Filament/Resources'),
                for: 'Appetiser\\Admin\\Filament\\Resources'
            )
            ->discoverPages(
                in: base_path('modules/AdminModule/src/Filament/Pages'),
                for: 'Appetiser\\Admin\\Filament\\Pages'
            )
            ->discoverResources(
                in: base_path('modules/ReportingModule/src/Filament/Resources'),
                for: 'Appetiser\\Reporting\\Filament\\Resources'
            )
            ->discoverPages(
                in: base_path('modules/ReportingModule/src/Filament/Pages'),
                for: 'Appetiser\\Reporting\\Filament\\Pages'
            )
            // ->discoverResources(
            //     in: base_path('modules/AuthModule/src/Filament/Resources'),
            //     for: 'Appetiser\\Auth\\Filament\\Resources'
            // )
            ->discoverPages(
                in: base_path('modules/AuthModule/src/Filament/Pages'),
                for: 'Appetiser\\Auth\\Filament\\Pages'
            )
            ->discoverResources(
                in: base_path('modules/AppSettingsModule/src/Filament/Resources'),
                for: 'Appetiser\\AppSettings\\Filament\\Resources'
            )
            ->discoverPages(
                in: base_path('modules/AppSettingsModule/src/Filament/Pages'),
                for: 'Appetiser\\AppSettings\\Filament\\Pages'
            )
            ->discoverResources(
                in: base_path('modules/FAQModule/src/Filament/Resources'),
                for: 'Appetiser\\Faq\\Filament\\Resources'
            )
            ->discoverPages(
                in: base_path('modules/FAQModule/src/Filament/Pages'),
                for: 'Appetiser\\Faq\\Filament\\Resources'
            )
            ->discoverResources(
                in: base_path('modules/AppSettingsModule/src/Filament/Resources'),
                for: 'Appetiser\\AppSettings\\Filament\\Resources'
            )
            ->discoverPages(
                in: base_path('modules/AppSettingsModule/src/Filament/Pages'),
                for: 'Appetiser\\AppSettings\\Filament\\Pages'
            )
            ->pages([
                Dashboard::class,
            ])
            // ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            // ->widgets([
            //     FirstInteractionStatsOverview::class,
            //     SignUpStatsOverview::class,
            //     EngagementRateStatsOverview::class,
            // ])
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
            ])
            ->authGuard('cms_admin');
    }
}
