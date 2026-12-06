<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DocumentResource\Pages;
use App\Models\Document;
use Illuminate\Database\Eloquent\Model;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationLabel = 'Files';

    protected static ?string $modelLabel = 'file';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('upload')
                ->label('File')
                ->disk('s3')
                ->directory('documents')
                ->visibility('private')
                ->required()
                ->visibleOn('create'),

            TextInput::make('name')
                ->label('Display name')
                ->required()
                ->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('mime_type')
                    ->label('Type')
                    ->badge(),

                TextColumn::make('human_size')
                    ->label('Size'),

                TextColumn::make('temporary_url')
                    ->label('URL')
                    ->copyable()
                    ->copyMessage('Link copied (valid 10 minutes)')
                    ->limit(30)
                    ->tooltip('Copyable link, expires in 10 minutes'),

                TextColumn::make('created_at')
                    ->label('Uploaded')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    /* ---- RBAC: each action checks its Spatie permission ---- */

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('documents.view') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('documents.create') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('documents.update') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('documents.delete') ?? false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDocuments::route('/'),
            'create' => Pages\CreateDocument::route('/create'),
            'edit' => Pages\EditDocument::route('/{record}/edit'),
        ];
    }
}
