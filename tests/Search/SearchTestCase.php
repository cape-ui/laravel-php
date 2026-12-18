<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Tests\Search;

use CapeUi\Laravel\Search\Search;
use CapeUi\Laravel\CapeServiceProvider;
use CapeUi\Laravel\Tests\Search\Fixtures\AdminUsersSource;
use CapeUi\Laravel\Tests\Search\Fixtures\ArrayRecentStore;
use CapeUi\Laravel\Tests\Search\Fixtures\StaticSource;
use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Laravel\Scout\ScoutServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class SearchTestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            BladeIconsServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            ScoutServiceProvider::class,
            CapeServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('scout.driver', 'collection');
        $app['config']->set('auth.providers.users.model', Fixtures\User::class);
    }

    protected function defineRoutes($router): void
    {
        $router->middleware(['web', 'auth'])->group(function (): void {
            Search::route('search', [StaticSource::class, AdminUsersSource::class])->name('search');
            Search::route('remembering-search', [StaticSource::class], ArrayRecentStore::class)->name('remembering-search');
            Search::recentRoute('remembering-search/recent', ArrayRecentStore::class)->name('remembering-search.recent');
        });
    }

    protected function defineDatabaseMigrations(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('is_admin')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });
    }
}
