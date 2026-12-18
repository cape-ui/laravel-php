<?php

declare(strict_types=1);

namespace CapeUi\Laravel\FileManager\Models;

use CapeUi\Laravel\FileManager\FileManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    public function getTable(): string
    {
        return FileManager::table('comments');
    }

    protected $guarded = [];

    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class, 'file_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(FileManager::userModel());
    }
}
