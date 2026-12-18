<?php

declare(strict_types=1);

namespace CapeUi\Laravel\FileManager\Models;

use CapeUi\Laravel\FileManager\FileManager;
use Illuminate\Database\Eloquent\Model;

class Preference extends Model
{
    public function getTable(): string
    {
        return FileManager::table('preferences');
    }

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'info_width' => 'integer',
            'info_open' => 'boolean',
            'tree_width' => 'integer',
            'tabs' => 'array',
            'active_tab' => 'integer',
        ];
    }
}
