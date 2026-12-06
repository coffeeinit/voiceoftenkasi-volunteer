<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class ScanAttendance extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-qr-code';

    protected static ?string $navigationLabel = 'Scan attendance';

    protected static ?string $slug = 'scan-attendance';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.scan-attendance';

    public static function canAccess(array $parameters = []): bool
    {
        return auth()->user()?->can('attendance.create') ?? false;
    }
}
