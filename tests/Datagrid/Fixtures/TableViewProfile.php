<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Tests\Datagrid\Fixtures;

use Illuminate\Database\Eloquent\Model;

class TableViewProfile extends Model
{
    protected $guarded = [];

    protected $casts = ['payload' => 'array', 'is_default' => 'boolean'];
}
