<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Tests\Datagrid\Fixtures;

use Illuminate\Database\Eloquent\Model;

class TablePreference extends Model
{
    protected $guarded = [];

    protected $casts = ['value' => 'json'];
}
