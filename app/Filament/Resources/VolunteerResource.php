<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VolunteerResource\Pages;
use App\Filament\Resources\VolunteerResource\RelationManagers;
use App\Models\Volunteer;
use App\Notifications\AttendanceSummary;
use App\Services\Reports\VolunteerExport;
use Illuminate\Database\Eloquent\Model;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Notifications\Notification;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Spatie\SimpleExcel\SimpleExcelWriter;

class VolunteerResource extends Resource
{
    protected static ?string $model = Volunteer::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Volunteers';

    protected static ?string $recordTitleAttribute = 'first_name';

    public static function form(Schema $schema): Schema
    {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $interests = ['Awareness Programs', 'Children Welfare', 'Community Development', 'Disaster Relief', 'Education', 'Elderly Care', 'Environment', 'Healthcare'];
        $blood = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];

        return $schema->components([
            Section::make('About')->columns(2)->schema([
                TextInput::make('first_name')->required()->maxLength(100),
                TextInput::make('last_name')->required()->maxLength(100),
                DatePicker::make('dob'),
                TextInput::make('email')->email()->maxLength(150),
                Select::make('blood_group')->options(array_combine($blood, $blood))->required(),
                TextInput::make('contact_no')->tel()->required()->maxLength(20),
                TextInput::make('whatsapp_no')->tel()->required()->maxLength(20),
                TextInput::make('qualification')->required()->maxLength(150),
                TextInput::make('occupation')->required()->maxLength(150),
            ]),
            Section::make('Address')->columns(2)->schema([
                TextInput::make('address1')->required()->maxLength(200)->columnSpanFull(),
                TextInput::make('address2')->maxLength(200)->columnSpanFull(),
                TextInput::make('city')->required()->maxLength(100),
                TextInput::make('state')->required()->maxLength(100),
                TextInput::make('zip')->required()->maxLength(10),
            ]),
            Section::make('Availability')->schema([
                CheckboxList::make('days')->options(array_combine($days, $days))->required()->columns(4),
                CheckboxList::make('interests')->options(array_combine($interests, $interests))->required()->columns(4),
                Select::make('donate')->options(['Yes' => 'Yes', 'No' => 'No'])->required(),
                TextInput::make('travel_km')->numeric(),
                Textarea::make('motto')->required()->columnSpanFull(),
            ]),
            Section::make('Photo and social')->columns(2)->schema([
                FileUpload::make('photo')->image()->directory('volunteers')->disk('local')->visibility('private')->columnSpanFull(),
                TextInput::make('instagram')->maxLength(200),
                TextInput::make('facebook')->maxLength(200),
                TextInput::make('twitter')->maxLength(200),
                TextInput::make('linkedin')->maxLength(200),
            ]),
            Select::make('status')->options(['active' => 'Active', 'inactive' => 'Inactive'])->required()->default('active'),
            Section::make('Login')
                ->description('Used by the volunteer to view their own profile and attendance.')
                ->schema([
                    TextInput::make('password')
                        ->password()
                        ->revealable()
                        ->dehydrateStateUsing(fn (?string $state) => filled($state) ? Hash::make($state) : null)
                        ->dehydrated(fn (?string $state) => filled($state))
                        ->helperText('Leave blank to keep the current password.')
                        ->maxLength(255),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('attendances'))
            ->columns([
                ImageColumn::make('photo')
                    ->getStateUsing(fn (Volunteer $record) => $record->photo ? route('volunteers.photo', $record) : null)
                    ->circular(),
                TextColumn::make('registration_id')->label('ID')->searchable(),
                TextColumn::make('first_name')->label('First name')->searchable(),
                TextColumn::make('last_name')->label('Last name')->searchable(),
                TextColumn::make('contact_no')->label('Contact')->searchable(),
                TextColumn::make('city')->searchable(),
                TextColumn::make('status')->badge()->color(fn (string $state) => $state === 'active' ? 'success' : 'gray'),
                TextColumn::make('created_at')->label('Registered')->dateTime('d M Y')->sortable(),
                TextColumn::make('total_hours')
                    ->label('Hours')
                    ->state(fn (Volunteer $record) => $record->totalHours())
                    ->suffix(' h'),
            ])
            ->filters([
                SelectFilter::make('status')->options(['active' => 'Active', 'inactive' => 'Inactive']),
                SelectFilter::make('blood_group')->options(array_combine(
                    $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'],
                    $bloodGroups,
                )),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Volunteer $record) => static::getUrl('view', ['record' => $record])),
                Action::make('print')
                    ->label('Print')
                    ->icon('heroicon-o-printer')
                    ->url(fn (Volunteer $record) => route('volunteers.print', $record))
                    ->openUrlInNewTab()
                    ->visible(fn () => auth()->user()?->can('volunteers.view')),
                Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn (Volunteer $record) => route('volunteers.pdf', $record))
                    ->openUrlInNewTab()
                    ->visible(fn () => auth()->user()?->can('volunteers.view')),
                Action::make('email_summary')
                    ->label('Email summary')
                    ->icon('heroicon-o-envelope')
                    ->requiresConfirmation()
                    ->modalDescription('Sends this volunteer their attendance summary as a PDF to their own email address.')
                    ->visible(fn (Volunteer $record) => filled($record->email) && (auth()->user()?->can('reports.export') ?? false))
                    ->action(function (Volunteer $record): void {
                        $record->notify(new AttendanceSummary);

                        Notification::make()
                            ->title('Summary queued for '.$record->email)
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('activate')
                        ->label('Mark active')
                        ->visible(fn () => auth()->user()?->can('volunteers.update'))
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'active']))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('deactivate')
                        ->label('Mark inactive')
                        ->visible(fn () => auth()->user()?->can('volunteers.update'))
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'inactive']))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('export_excel')
                        ->label('Export Excel')
                        ->icon('heroicon-o-table-cells')
                        ->visible(fn () => auth()->user()?->can('reports.export'))
                        ->action(fn (Collection $records) => SimpleExcelWriter::streamDownload(
                            'volunteers-'.now()->format('Y-m-d').'.xlsx',
                        )->addRows(VolunteerExport::rows($records))->toBrowser()),
                    BulkAction::make('export_pdf')
                        ->label('Export PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->visible(fn () => auth()->user()?->can('reports.export'))
                        ->action(fn (Collection $records) => response(
                            VolunteerExport::pdf($records),
                            200,
                            [
                                'Content-Type' => 'application/pdf',
                                'Content-Disposition' => 'attachment; filename="volunteers-'.now()->format('Y-m-d').'.pdf"',
                                'Cache-Control' => 'private, no-store',
                            ],
                        )),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /* ---- RBAC: each action checks its Spatie permission ---- */

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('volunteers.view') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('volunteers.create') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('volunteers.update') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('volunteers.delete') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('volunteers.delete') ?? false;
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\AttendancesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVolunteers::route('/'),
            'create' => Pages\CreateVolunteer::route('/create'),
            'view' => Pages\ViewVolunteer::route('/{record}'),
            'edit' => Pages\EditVolunteer::route('/{record}/edit'),
        ];
    }
}
