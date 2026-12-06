<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use App\Models\Volunteer;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Admin dashboard: a few live numbers, nothing more. */
class VolunteerStatsWidget extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return auth()->user()?->can('dashboard.view') ?? false;
    }

    protected function getStats(): array
    {
        $active = Volunteer::where('status', 'active')->count();

        return [
            Stat::make('Volunteers', Volunteer::count())
                ->description($active.' active'),
            Stat::make('Checked in now', Attendance::whereNull('check_out_at')->count()),
            Stat::make('Check-ins today', Attendance::whereDate('check_in_at', today())->count()),
        ];
    }
}
