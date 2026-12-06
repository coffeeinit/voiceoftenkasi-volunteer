<?php

namespace App\Filament\Volunteer\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VolunteerHoursWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $volunteer = auth()->guard('volunteer')->user();
        $open = $volunteer->openAttendance();

        return [
            Stat::make('Hours contributed', $volunteer->totalHours().' h'),
            Stat::make('Sessions', $volunteer->attendances()->count()),
            Stat::make('Right now', $open ? 'Checked in' : 'Not checked in')
                ->description($open ? 'Since '.$open->check_in_at->format('d M, h:i A') : null),
        ];
    }
}
