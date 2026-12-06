<?php

namespace App\Filament\Resources\DocumentResource\Pages;

use App\Filament\Resources\DocumentResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CreateDocument extends CreateRecord
{
    protected static string $resource = DocumentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $path = $data['upload'] ?? null;

        if (! is_string($path) || $path === '') {
            throw ValidationException::withMessages([
                'upload' => 'The file upload did not complete. Please try again.',
            ]);
        }

        unset($data['upload']);

        $disk = Storage::disk('s3');

        $data['path'] = $path;
        $data['mime_type'] = $disk->mimeType($path);
        $data['size'] = $disk->size($path);
        $data['uploaded_by'] = Auth::id();

        return $data;
    }
}
