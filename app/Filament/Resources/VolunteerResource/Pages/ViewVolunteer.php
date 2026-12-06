<?php

namespace App\Filament\Resources\VolunteerResource\Pages;

use App\Filament\Resources\VolunteerResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ViewVolunteer extends ViewRecord
{
    protected static string $resource = VolunteerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('print')
                ->label('Print')
                ->icon('heroicon-o-printer')
                ->url(fn () => route('volunteers.print', $this->getRecord()))
                ->openUrlInNewTab()
                ->visible(fn () => auth()->user()?->can('volunteers.view')),
            EditAction::make()->visible(fn () => auth()->user()?->can('volunteers.update')),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Profile')->columns(3)->schema([
                ImageEntry::make('photo')
                    ->state(fn ($record) => $record->photo ? route('volunteers.photo', $record) : null)
                    ->circular()
                    ->columnSpan(1),
                TextEntry::make('registration_id')->label('Registration ID'),
                TextEntry::make('full_name')->label('Name'),
                TextEntry::make('status')->badge()->color(fn (string $state) => $state === 'active' ? 'success' : 'gray'),
                TextEntry::make('contact_no')->label('Contact'),
                TextEntry::make('whatsapp_no')->label('WhatsApp'),
                TextEntry::make('email'),
                TextEntry::make('blood_group')->label('Blood group'),
                TextEntry::make('city'),
                TextEntry::make('state'),
                TextEntry::make('qualification'),
                TextEntry::make('occupation'),
                TextEntry::make('days')->label('Available days')->listWithLineBreaks()->bulleted(),
                TextEntry::make('interests')->listWithLineBreaks()->bulleted(),
                TextEntry::make('motto')->columnSpanFull(),
                TextEntry::make('total_hours')
                    ->label('Total hours contributed')
                    ->state(fn ($record) => $record->totalHours().' h')
                    ->columnSpanFull(),
            ]),
            Section::make('QR code')
                ->description('Scan this at check-in / check-out, or hand it to the volunteer.')
                ->schema([
                    ImageEntry::make('qr')
                        ->label('')
                        ->state(fn ($record) => route('volunteers.qr', $record))
                        ->height(180),
                ]),
        ]);
    }
}
