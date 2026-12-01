<?php

namespace App\Providers\Filament;

use App\Http\Middleware\EnsureAccountIsApproved;
use App\Models\Soumission;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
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
            ->authGuard('web')
            ->authMiddleware([
                Authenticate::class,
                EnsureAccountIsApproved::class,
            ])
            ->colors([
                'primary' => Color::Cyan,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            // Cloche de notifications : inscriptions, propositions et signalements à traiter.
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->brandName('Data Forum — Administration')
            ->navigationItems([
                NavigationItem::make('Propositions à relire')
                    ->url(fn (): string => route('committee.submissions.index'))
                    ->icon('heroicon-o-inbox-stack')
                    ->badge(fn (): ?string => ($count = Soumission::query()->where('status', Soumission::STATUS_PENDING)->count()) > 0 ? (string) $count : null)
                    ->sort(1),
                NavigationItem::make('Retour au site')
                    ->url(fn (): string => route('member.home'))
                    ->icon('heroicon-o-arrow-left-start-on-rectangle')
                    ->sort(99),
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
            ]);
    }
}
