<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Tests\Browser;

use CapeUi\Laravel\FileManager\FileManager;
use CapeUi\Laravel\FileManager\FileManagerPage;
use CapeUi\Laravel\FileManager\Http\FileManagerRoutes;
use CapeUi\Laravel\FileManager\Location;
use CapeUi\Laravel\FileManager\Models\Folder;
use CapeUi\Laravel\FileManager\Search\FileSearchSource;
use CapeUi\Laravel\FileManager\Services\FileStore;
use CapeUi\Laravel\Search\Search;
use CapeUi\Laravel\Tests\Datagrid\Fixtures\InvoiceTableController;
use CapeUi\Laravel\Tests\Datagrid\Fixtures\TablePreference;
use CapeUi\Laravel\Tests\Datagrid\Fixtures\TableViewProfile;
use CapeUi\Laravel\Tests\Datagrid\Fixtures\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File as Disk;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class BrowserServiceProvider extends ServiceProvider
{
    private const string STORAGE = __DIR__.'/storage';

    public function register(): void
    {
        Disk::ensureDirectoryExists(self::STORAGE);

        if (! is_file(self::STORAGE.'/app.sqlite')) {
            touch(self::STORAGE.'/app.sqlite');
        }

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => self::STORAGE.'/app.sqlite',
            'session.driver' => 'file',
            'session.files' => self::STORAGE.'/sessions',
            'queue.default' => 'sync',
            'auth.providers.users.model' => User::class,
            'filesystems.disks.filemanager' => ['driver' => 'local', 'root' => self::STORAGE.'/files', 'serve' => false, 'throw' => false],
            'cape.filemanager.hash_salt' => 'browser-tests',
            'cape.filemanager.page_route' => 'files',
            'cape.filemanager.volumes' => ['shared' => ['name' => 'Shared', 'disk' => 'filemanager']],
            'cape.datagrid.view_profiles.model' => TableViewProfile::class,
            'cape.datagrid.preferences.model' => TablePreference::class,
        ]);

        Disk::ensureDirectoryExists(self::STORAGE.'/sessions');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom([__DIR__.'/migrations', __DIR__.'/../../database/migrations/filemanager']);

        Route::middleware('web')->group(function (): void {
            Route::get('e2e/start', fn () => $this->start());

            Route::middleware('auth')->group(function (): void {
                Route::get('/', fn () => 'The page itself is served by the frontend.')->name('files');
                Route::get('files/props', fn (Request $request, FileManagerPage $page) => response()->json($page->props($request)));
                Route::prefix('files/api')->group(fn () => FileManagerRoutes::register());

                Search::route('search', [FileSearchSource::class], SessionRecentHits::class)->name('search');
                Search::recentRoute('search/recent', SessionRecentHits::class)->name('search.recent');
                Route::get('search/props', fn () => response()->json(Search::props(route('search'), route('search.recent'))));

                Route::get('invoices', [InvoiceRows::class, 'rows']);
                Route::get('invoices/page', [InvoiceRows::class, 'page']);
                Route::post('invoices/views', [InvoiceTableController::class, 'storeViewProfile'])->name('invoices.views.store');
                Route::patch('invoices/views/{profile}', [InvoiceTableController::class, 'updateViewProfile'])->name('invoices.views.update');
                Route::delete('invoices/views/{profile}', [InvoiceTableController::class, 'destroyViewProfile']);
            });
        });
    }

    private function start(): array
    {
        Artisan::call('migrate:fresh', ['--force' => true]);
        Disk::deleteDirectory(self::STORAGE.'/files');

        $user = User::query()->create(['name' => 'Marina Tide', 'email' => 'marina@example.com', 'password' => 'secret']);
        Auth::login($user);

        $at = fn (?Folder $folder): Location => new Location(FileManager::volume(), $folder);
        $store = app(FileStore::class);
        $contracts = Folder::query()->create(['name' => 'Contracts', 'volume' => 'shared']);
        Folder::query()->create(['name' => 'Photos', 'volume' => 'shared']);
        $year = Folder::query()->create(['name' => '2026', 'volume' => 'shared', 'parent_id' => $contracts->id]);

        $store->store(UploadedFile::fake()->createWithContent('readme.txt', 'Welcome to the shared drive'), $at(null), $user);
        $store->store(UploadedFile::fake()->createWithContent('offer.txt', 'Offer for the harbour crane'), $at($contracts), $user);
        $store->store(UploadedFile::fake()->createWithContent('signed.txt', 'Signed copy'), $at($year), $user);

        return ['user' => $user->name];
    }
}
