<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class Document extends Model
{
    protected $fillable = ['name', 'path', 'mime_type', 'size', 'uploaded_by'];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getTemporaryUrlAttribute(): string
    {
        return Storage::disk('s3')->temporaryUrl($this->path, now()->addMinutes(10));
    }

    public function getHumanSizeAttribute(): string
    {
        $bytes = $this->size ?? 0;

        return match (true) {
            $bytes >= 1024 ** 3 => round($bytes / 1024 ** 3, 1).' GB',
            $bytes >= 1024 ** 2 => round($bytes / 1024 ** 2, 1).' MB',
            $bytes >= 1024 => round($bytes / 1024, 1).' KB',
            default => $bytes.' B',
        };
    }

    protected static function booted(): void
    {
        static::deleting(function (Document $document): void {
            if (blank($document->path)) {
                return;
            }

            $disk = Storage::disk('s3');

            if ($disk->exists($document->path) && ! $disk->delete($document->path)) {
                throw new RuntimeException('The S3 file could not be deleted. The document record was not removed.');
            }
        });
    }
}
