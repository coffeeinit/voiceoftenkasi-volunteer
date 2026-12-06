<?php

namespace App\Filament\Pages;

use App\Models\Attendance;
use App\Models\Volunteer;
use App\Services\AttendanceService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AttendanceLog extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Attendance log';

    protected string $view = 'filament.pages.attendance-log';

    public static function canAccess(array $parameters = []): bool
    {
        return auth()->user()?->can('attendance.view') ?? false;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('log_now')
                ->label('Log now (manual)')
                ->visible(fn () => auth()->user()?->can('attendance.create'))
                ->icon('heroicon-o-bolt')
                ->schema([
                    Select::make('volunteer_id')
                        ->label('Volunteer')
                        ->options(fn () => Volunteer::query()
                            ->orderBy('first_name')
                            ->get()
                            ->mapWithKeys(fn (Volunteer $volunteer) => [
                                $volunteer->id => "{$volunteer->full_name} ({$volunteer->registration_id})",
                            ])
                            ->all())
                        ->searchable()
                        ->required(),
                    Select::make('day_type')
                        ->label('Day type')
                        ->options(['normal' => 'Normal day', 'event' => 'Event day'])
                        ->default('normal')
                        ->required(),
                ])
                ->action(function (array $data, AttendanceService $attendanceService): void {
                    $volunteer = Volunteer::findOrFail($data['volunteer_id']);

                    $result = $attendanceService->toggle(
                        $volunteer,
                        $data['day_type'],
                        source: 'manual',
                        loggedByUserId: auth()->id(),
                    );

                    Notification::make()
                        ->title($result['action'] === 'checked_in'
                            ? "{$volunteer->full_name} checked in."
                            : "{$volunteer->full_name} checked out.")
                        ->success()
                        ->send();

                    $this->resetTable();
                }),
            Action::make('scan')
                ->label('Scan QR')
                ->visible(fn () => auth()->user()?->can('attendance.create'))
                ->icon('heroicon-o-qr-code')
                ->url(fn () => route('filament.admin.pages.scan-attendance')),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Attendance::query()->with('volunteer')->latest('check_in_at'))
            ->columns([
                TextColumn::make('volunteer.full_name')
                    ->label('Volunteer')
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('volunteer', function (Builder $volunteerQuery) use ($search): void {
                            $volunteerQuery
                                ->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('registration_id', 'like', "%{$search}%");
                        });
                    }),
                TextColumn::make('day_type')->badge()->formatStateUsing(fn (string $state) => ucfirst($state)),
                TextColumn::make('check_in_at')->label('Checked in')->dateTime('d M Y, h:i A')->sortable(),
                TextColumn::make('check_out_at')
                    ->label('Checked out')
                    ->dateTime('d M Y, h:i A')
                    ->placeholder('Still checked in')
                    ->sortable(),
                TextColumn::make('hours')->state(fn (Attendance $record) => $record->hours())->suffix(' h'),
                TextColumn::make('source')->badge()->color(fn (string $state) => $state === 'qr' ? 'info' : 'gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('day_type')
                    ->options(['normal' => 'Normal day', 'event' => 'Event day']),
                Tables\Filters\TernaryFilter::make('open')
                    ->label('Currently checked in')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNull('check_out_at'),
                        false: fn (Builder $query) => $query->whereNotNull('check_out_at'),
                    ),
            ])
            ->recordActions([
                Action::make('end_now')
                    ->label('End now')
                    ->icon('heroicon-o-stop')
                    ->requiresConfirmation()
                    ->visible(fn (Attendance $record) => $record->isOpen() && (auth()->user()?->can('attendance.update') ?? false))
                    ->action(fn (Attendance $record) => $record->update(['check_out_at' => now()])),
            ]);
    }
}
