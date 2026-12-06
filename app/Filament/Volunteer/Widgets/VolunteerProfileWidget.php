<?php

namespace App\Filament\Volunteer\Widgets;

use Filament\Widgets\Widget;

class VolunteerProfileWidget extends Widget
{
    protected string $view = 'filament.volunteer.widgets.profile';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'volunteer' => auth()->guard('volunteer')->user(),
        ];
    }
}
