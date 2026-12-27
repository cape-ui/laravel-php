<?php

declare(strict_types=1);

namespace CapeUi\Laravel\FileManager\Models;

use CapeUi\Laravel\FileManager\FileManager;
use CapeUi\Laravel\FileManager\Models\Concerns\HasMediaDirectory;
use CapeUi\Laravel\FileManager\Volume;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class File extends Model
{
    use HasMediaDirectory;
    use SoftDeletes;

    public function getTable(): string
    {
        return FileManager::table('files');
    }

    protected $guarded = [];

    protected function casts(): array
    {
        return ['trash_root' => 'boolean'];
    }

    // A record forgotten after the file vanished from a real folder must not delete anything else on that disk.
    public bool $removesOriginal = true;

    protected static function booted(): void
    {
        static::forceDeleted(function (self $file): void {
            $file->mediaDisk()->delete(array_values(array_filter([
                $file->thumbnail_path,
                $file->volume()->helperPath('text', $file->mediaHash(), 'txt'),
            ])));

            if ($file->removesOriginal && $file->path !== null) {
                $file->removeOriginal($file->volume(), $file->path);
            }
        });
    }

    public function volume(): Volume
    {
        return FileManager::volume($this->getAttribute('volume'));
    }

    public function forget(): void
    {
        $this->removesOriginal = false;
        $this->forceDelete();
    }

    public function removeOriginal(Volume $volume, string $path): void
    {
        // Moves before 1.2.1 could give several files one path or one directory.
        if (self::withTrashed()->where('volume', $volume->key)->where('path', $path)->whereKeyNot($this->getKey())->exists()) {
            return;
        }

        $disk = $volume->filesystem();
        $disk->delete($path);
        $directory = dirname($path);

        if (! $volume->isDirect() && $directory !== '.' && $disk->allFiles($directory) === []) {
            $disk->deleteDirectory($directory);
        }
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'file_id');
    }

    public function content(): HasOne
    {
        return $this->hasOne(FileContent::class, 'file_id');
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(FileManager::userModel(), 'uploaded_by_id');
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(FileManager::userModel(), 'deleted_by_id');
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }
}
