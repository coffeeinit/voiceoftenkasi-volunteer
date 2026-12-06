<?php

namespace App\Providers\Filament;

use App\Filament\Volunteer\Widgets\MyAttendanceWidget;
use App\Filament\Volunteer\Widgets\VolunteerHoursWidget;
use App\Filament\Volunteer\Widgets\VolunteerProfileWidget;
use App\Http\Middleware\RedirectGuestsToLogin;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * Volunteer-facing panel: login, own profile, QR code and attendance.
 * Uses the `volunteer` guard, so admin accounts cannot sign in here.
 */
class VolunteerPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('volunteer')
            ->path('volunteer')
            ->authGuard('volunteer')
            ->brandName('Voice of Tenkasi')
            ->colors(['primary' => Color::Blue])
            ->pages([Dashboard::class])
            ->widgets([
                VolunteerProfileWidget::class,
                VolunteerHoursWidget::class,
                MyAttendanceWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                \Filament\Http\Middleware\DisableBladeIconComponents::class,
                \Filament\Http\Middleware\DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([RedirectGuestsToLogin::class]);
    }
}
