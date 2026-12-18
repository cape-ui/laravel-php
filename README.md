# Cape Laravel

The Laravel backend for [Cape UI](https://www.npmjs.com/package/@cape-ui/cape-ui). It answers the
server contracts of Cape's datagrid, search and file manager with ready-made pieces.

Cape components describe the endpoints they need themselves. This package is one
implementation of those contracts, not a requirement: an application may answer them with
its own code instead, for one feature or for all of them.

## What it does not do

It registers no routes, no pages, no migrations and no schedule. Installing it changes
nothing in an application. A feature exists where the application's own code connects it:
the application chooses the address, the middleware and the access rules.

## Installation

```bash
composer require cape-ui/laravel-php
npm install @cape-ui/cape-ui
```

Optional, when the defaults do not fit:

```bash
php artisan vendor:publish --tag=cape-config
```

The package works with any way of bringing Vue onto a page: Laravel Islands, Inertia, or a
separate frontend talking to an API. It depends on none of them.

## Requests from the browser

Cape sends every request through the client the frontend hands it. For session-based
Laravel routes that client has to carry the CSRF token.

With Laravel Islands, `withCape` does it:

```js
import { startVueIslands } from '@aaix/laravel-islands/vue';
import { withCape } from '@aaix/laravel-islands/cape';

startVueIslands(islands, { setup: withCape() });
```

With Inertia or any other Vue app, pass a client to the plugin:

```js
import { createHttpClient, cape } from '@cape-ui/cape-ui/vue';

const token = () => decodeURIComponent(document.cookie.match(/XSRF-TOKEN=([^;]+)/)?.[1] ?? '');

app.use(cape, { http: createHttpClient({ headers: () => ({ 'X-XSRF-TOKEN': token() }) }) });
```

Downloads, file content and thumbnails are plain links the browser opens itself; they rely
on the session cookie.

## Datagrid

Rows come from the application's own controller, in the shape the
[datagrid contract](https://github.com/cape-ui/cape-ui/blob/main/docs/contracts/datagrid.md)
names. The package adds what is tedious to write per table: saved views and preferences.

Two models of the application hold the data; `config/cape.php` names them.

| Model | Columns |
| --- | --- |
| saved views | `public_ref` (unique), `user_id`, `section`, `name`, `is_default` (boolean), `payload` (json) |
| preferences | `user_id`, `section`, `key`, `value` (json); unique per `user_id`, `section`, `key` |

A controller says what a view and a preference may carry and gets the endpoints from two
traits:

```php
use CapeUi\Laravel\Datagrid\Concerns\HandlesPreferences;
use CapeUi\Laravel\Datagrid\Concerns\HandlesViewProfiles;
use CapeUi\Laravel\Datagrid\Preferences\PreferenceSchema;
use CapeUi\Laravel\Datagrid\Preferences\PreferenceStore;
use CapeUi\Laravel\Datagrid\ViewProfiles\ViewProfileSchema;
use CapeUi\Laravel\Datagrid\ViewProfiles\ViewProfileStore;

class InvoiceTableController extends Controller
{
    use HandlesPreferences;
    use HandlesViewProfiles;

    protected function viewProfiles(): ViewProfileStore
    {
        return new ViewProfileStore('invoices', ViewProfileSchema::make()->text('q')->choice('status', ['open', 'paid']));
    }

    protected function preferences(): PreferenceStore
    {
        return new PreferenceStore('invoices', PreferenceSchema::make()->columns(['number', 'customer', 'total']));
    }
}
```

```php
Route::post('invoices/views', [InvoiceTableController::class, 'storeViewProfile'])->name('invoices.views.store');
Route::patch('invoices/views/{profile}', [InvoiceTableController::class, 'updateViewProfile'])->name('invoices.views.update');
Route::delete('invoices/views/{profile}', [InvoiceTableController::class, 'destroyViewProfile']);
Route::put('invoices/preferences', [InvoiceTableController::class, 'updatePreference']);
```

The page hands the table its starting state: `$store->forUser($userId)` for the views,
`$store->defaultFor($userId)` for the view to open on, `$store->shared($ref, $userId)` for a
view opened by link, and `route('invoices.views.update', '__REF__')` as `profileUrl`.

## Search

A source says what it finds and who may see it:

```php
use CapeUi\Laravel\Search\Contracts\SearchSource;
use CapeUi\Laravel\Search\SearchHit;

class OrderSource implements SearchSource
{
    public function key(): string { return 'orders'; }

    public function label(): string { return __('Orders'); }

    public function isVisibleTo(Authenticatable $user): bool { return $user->can('orders.view'); }

    public function search(string $query, int $limit): array
    {
        return Order::query()->where('number', 'like', "{$query}%")->limit($limit)->get()
            ->map(fn (Order $order) => new SearchHit(title: $order->number, url: route('orders.show', $order), icon: 'o-document'))
            ->all();
    }
}
```

`ScoutSource` is a base class for sources on Laravel Scout. `LeadsForQuery` moves a source
to the front for queries it recognises, `ProvidesSearchTips` adds examples to the empty
state.

The application registers the endpoint, and the one for remembered hits if it wants them
kept on the server (a class implementing `RecentHitStore`):

```php
use CapeUi\Laravel\Search\Search;

Route::middleware(['web', 'auth'])->group(function () {
    Search::route('search', [OrderSource::class, CustomerSource::class], RecentHits::class)->name('search');
    Search::recentRoute('search/recent', RecentHits::class)->name('search.recent');
});
```

`Search::props()` builds what `GlobalSearch` takes:

```php
Search::props(route('search'), route('search.recent'));
```

Hits name their icons. With `blade-ui-kit/blade-heroicons` installed the answer carries the
drawing of every Heroicon a hit names (`o-document`, `m-user`); without it the frontend
registers the icons it uses.

## File manager

### Setup

```bash
php artisan vendor:publish --tag=cape-filemanager-migrations
php artisan migrate
```

Define the disk the first drive uses in `config/filesystems.php`; the default drive expects
one named `filemanager`:

```php
'filemanager' => ['driver' => 'local', 'root' => storage_path('app/filemanager'), 'serve' => false, 'throw' => false],
```

Set `FILEMANAGER_HASH_SALT` in the environment and never change it afterwards.

Optional libraries: `intervention/image` with the `imagick` extension for thumbnails and
image details, `ext-zip` for downloading several items as one archive, the poppler tools
and tesseract for searching inside files.

### Routes

The application hosts the page and places the endpoints wherever it likes:

```php
use CapeUi\Laravel\FileManager\Http\FileManagerRoutes;

Route::middleware(['web', 'auth', 'can:files.use'])->prefix('files')->group(function () {
    Route::get('/', FilesController::class)->name('files');
    Route::prefix('api')->group(fn () => FileManagerRoutes::register());
});
```

`config('cape.filemanager.page_route')` names the page's route (`files` by default); search
hits and the file manager's own links point there. The endpoints are found by their
controller, so the prefix is free and no route name is taken.

### The page

`FileManagerPage::props()` reads the opened drive, folder and file from the request and
returns everything `FileManager` takes as props, as a plain array.

With Inertia:

```php
class FilesController
{
    public function __invoke(Request $request, FileManagerPage $page)
    {
        return Inertia::render('Files', ['fileManager' => $page->props($request)]);
    }
}
```

```vue
<script setup>
import { FileManager } from '@cape-ui/cape-ui/vue';

defineProps({ fileManager: Object });
</script>

<template>
    <FileManager v-bind="fileManager" />
</template>
```

With Laravel Islands the same array is the island's props:

```php
return view('files', ['props' => $page->props($request)]);
```

```blade
<x-island name="Files" :props="$props" />
```

For a separate frontend, return it as JSON.

### Access

Middleware on the application's routes is the first gate. On top of it:
`cape.filemanager.ability` is a Gate ability checked for the page and every endpoint, each
drive may name an `ability` to be seen and a `write_ability` to be changed, and
`transfer_ability` restricts copying and moving between drives.

### Upkeep

Nothing is scheduled by the package. An application that wants the trash emptied and
`direct` drives rescanned adds to `routes/console.php`:

```php
Schedule::command('cape:files-purge-trash')->dailyAt('03:15')->withoutOverlapping();
Schedule::command('cape:files-scan')->dailyAt('02:30')->withoutOverlapping();
```

`cape:files-extract-text` and `cape:files-measure-images` fill in search text and image
details for files stored before those features were set up.

### In the global search

`FileSearchSource` and `FileContentSearchSource` are search sources like any other; list
them in `Search::route()` to find files and their content from the global search.

## AI agents

`resources/boost/skills/cape-development/SKILL.md` is the guide for an agent building the
Laravel side of a Cape view. Laravel Boost picks it up on its own.

## Testing

```bash
composer test
```

Tests that produce thumbnails are skipped without the `imagick` extension.

`tests/Browser` runs Cape's own interface in a browser against this package: a small Laravel
application served by Testbench, and a Vite page mounting `FileManager`, `GlobalSearch` and a
table with saved views from the `cape-ui` checkout beside this repository.

```bash
cd tests/Browser/ui && npm install && npx playwright test
```
