<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Tests\FileManager\Fixtures;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $guarded = [];

    protected $casts = ['may_use_files' => 'boolean'];
}
