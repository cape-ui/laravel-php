<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Tests\FileManager;

use CapeUi\Laravel\FileManager\Search\FileContentSearchSource;
use CapeUi\Laravel\FileManager\FileManagerPage;
use CapeUi\Laravel\FileManager\Http\FileManagerRoutes;
use CapeUi\Laravel\FileManager\Search\FileSearchSource;
use CapeUi\Laravel\Search\Search;
use CapeUi\Laravel\Tests\FileManager\Fixtures\User;
use CapeUi\Laravel\CapeServiceProvider;
use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class FileManagerTestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('filemanager');
        Storage::fake('archive');
        Storage::fake('shared');
        Gate::define('filemanager.access', fn (User $user): bool => $user->may_use_files);
        Gate::define('filemanager.archive', fn (User $user): bool => str_starts_with($user->name, 'Member'));
    }

    protected function getPackageProviders($app): array
    {
        return [
            BladeIconsServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            CapeServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('cape.filemanager.hash_salt', 'test-salt');
        $app['config']->set('cape.filemanager.volumes', [
            'files' => ['name' => 'Files', 'disk' => 'filemanager'],
            'archive' => ['name' => 'Archive', 'disk' => 'archive', 'ability' => 'filemanager.archive'],
            'shared' => ['name' => 'Shared', 'disk' => 'shared', 'mode' => 'direct', 'root' => 'Projects'],
        ]);
        $app['config']->set('filesystems.disks.filemanager', ['driver' => 'local', 'root' => storage_path('framework/testing/disks/filemanager'), 'serve' => false, 'throw' => false]);
        $app['config']->set('filesystems.disks.archive', ['driver' => 'local', 'root' => storage_path('framework/testing/disks/archive')]);
        $app['config']->set('cape.filemanager.page_route', 'filemanager.index');
        $app['config']->set('cape.filemanager.ability', 'filemanager.access');
        $app['config']->set('queue.default', 'sync');
    }

    protected function defineRoutes($router): void
    {
        $router->middleware(['web', 'auth'])->group(function (): void {
            Search::route('search', [FileSearchSource::class, FileContentSearchSource::class])->name('search');

            Route::prefix('files')->group(function (): void {
                Route::get('/', fn (Request $request, FileManagerPage $page) => response()->json($page->props($request)))->name('filemanager.index');
                Route::prefix('api')->group(fn () => FileManagerRoutes::register());
            });
        });
    }

    protected function defineDatabaseMigrations(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('may_use_files')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        foreach (glob(__DIR__.'/../../database/migrations/filemanager/*.php') as $migration) {
            (require $migration)->up();
        }
    }

    protected function member(array $attributes = []): User
    {
        static $count = 0;
        $count++;

        return User::query()->create(['name' => 'Member '.$count, 'email' => "member{$count}@example.com", 'password' => 'secret', 'may_use_files' => true, ...$attributes]);
    }
}
