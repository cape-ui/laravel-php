<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Tests\Search\Fixtures;

use CapeUi\Laravel\Search\Contracts\LeadsForQuery;
use CapeUi\Laravel\Search\Contracts\ProvidesSearchTips;
use CapeUi\Laravel\Search\SearchHit;
use CapeUi\Laravel\Search\SearchTip;
use CapeUi\Laravel\Search\Sources\ScoutSource;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

/**
 * @extends ScoutSource<User>
 */
class AdminUsersSource extends ScoutSource implements LeadsForQuery, ProvidesSearchTips
{
    public function key(): string
    {
        return 'users';
    }

    public function label(): string
    {
        return 'Users';
    }

    public function isVisibleTo(Authenticatable $user): bool
    {
        return $user instanceof User && $user->is_admin;
    }

    public function leadsFor(string $query): bool
    {
        return str_starts_with($query, 'ore');
    }

    public function tips(): array
    {
        return [new SearchTip('alice@example.com', 'Finds a user by email')];
    }

    protected function model(): string
    {
        return User::class;
    }

    protected function toHit(Model $record): SearchHit
    {
        return new SearchHit($record->name, '/users/'.$record->id, $record->email, 'o-user');
    }
}
