<?php

namespace App\Filament\Volunteer\Widgets;

use App\Models\Attendance;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class MyAttendanceWidget extends TableWidget
{
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Attendance::query()
                ->where('volunteer_id', auth()->guard('volunteer')->id())
                ->latest('check_in_at'))
            ->columns([
                TextColumn::make('day_type')
                    ->label('Day type')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ucfirst($state)),
                TextColumn::make('check_in_at')
                    ->label('Checked in')
                    ->dateTime('d M Y, h:i A'),
                TextColumn::make('check_out_at')
                    ->label('Checked out')
                    ->dateTime('d M Y, h:i A')
                    ->placeholder('Still checked in'),
                TextColumn::make('hours')
                    ->state(fn (Attendance $record) => $record->hours().' h'),
            ])
            ->paginated([10]);
    }
}
