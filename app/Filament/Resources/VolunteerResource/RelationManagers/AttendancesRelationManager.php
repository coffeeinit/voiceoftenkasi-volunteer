<?php

namespace App\Filament\Resources\VolunteerResource\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AttendancesRelationManager extends RelationManager
{
    protected static string $relationship = 'attendances';

    protected static ?string $title = 'Attendance log';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return auth()->user()?->can('attendance.view') ?? false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('day_type')
                ->options(['normal' => 'Normal day', 'event' => 'Event day'])
                ->default('normal')
                ->required(),
            DateTimePicker::make('check_in_at')->required()->seconds(false),
            DateTimePicker::make('check_out_at')
                ->seconds(false)
                ->helperText('Leave blank for a session that is still open (volunteer not checked out yet).'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('day_type')->badge()->formatStateUsing(fn (string $state) => ucfirst($state)),
                TextColumn::make('check_in_at')->label('Checked in')->dateTime('d M Y, h:i A')->sortable(),
                TextColumn::make('check_out_at')->label('Checked out')
                    ->dateTime('d M Y, h:i A')
                    ->placeholder('Still checked in')
                    ->sortable(),
                TextColumn::make('hours')->state(fn ($record) => $record->hours())->suffix(' h')->label('Hours'),
                TextColumn::make('source')->badge()->color(fn (string $state) => $state === 'qr' ? 'info' : 'gray'),
            ])
            ->defaultSort('check_in_at', 'desc')
            ->headerActions([
                CreateAction::make()
                    ->label('Add entry manually')
                    ->visible(fn () => auth()->user()?->can('attendance.create')),
            ])
            ->recordActions([
                EditAction::make()->visible(fn () => auth()->user()?->can('attendance.update')),
                DeleteAction::make()->visible(fn () => auth()->user()?->can('attendance.delete')),
            ]);
    }
}
