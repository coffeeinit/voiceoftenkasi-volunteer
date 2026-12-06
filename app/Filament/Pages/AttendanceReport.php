<?php

namespace App\Filament\Pages;

use App\Services\Reports\AttendanceReport as Report;
use Filament\Pages\Page;

/** Hours per volunteer for a chosen period. Downloads are in the page. Needs reports.view. */
class AttendanceReport extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Attendance report';

    protected string $view = 'filament.pages.attendance-report';

    public static function canAccess(array $parameters = []): bool
    {
        return auth()->user()?->can('reports.view') ?? false;
    }

    protected function getViewData(): array
    {
        $report = app(Report::class);
        [$from, $to] = $report->range(request()->query('from'), request()->query('to'));

        return [
            'from' => $from,
            'to' => $to,
            'rows' => $report->summary($from, $to),
            'totalHours' => $report->totalHours($from, $to),
            'canExport' => auth()->user()?->can('reports.export') ?? false,
        ];
    }
}
