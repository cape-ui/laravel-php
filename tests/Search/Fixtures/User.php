<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Tests\Search\Fixtures;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Scout\Searchable;

class User extends Authenticatable
{
    use Searchable;

    protected $guarded = [];

    protected $casts = ['is_admin' => 'boolean'];

    /**
     * @return array{id: int, name: string, email: string}
     */
    public function toSearchableArray(): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'email' => $this->email];
    }
}
