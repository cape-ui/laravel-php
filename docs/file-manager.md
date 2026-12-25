# File manager

## Setup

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

## Routes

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

## The page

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

## Access

Middleware on the application's routes is the first gate. On top of it:
`cape.filemanager.ability` is a Gate ability checked for the page and every endpoint, each
drive may name an `ability` to be seen and a `write_ability` to be changed, and
`transfer_ability` restricts copying and moving between drives.

## Upkeep

Nothing is scheduled by the package. An application that wants the trash emptied and
`direct` drives rescanned adds to `routes/console.php`:

```php
Schedule::command('cape:files-purge-trash')->dailyAt('03:15')->withoutOverlapping();
Schedule::command('cape:files-scan')->dailyAt('02:30')->withoutOverlapping();
```

`cape:files-extract-text` and `cape:files-measure-images` fill in search text and image
details for files stored before those features were set up.

## In the global search

`FileSearchSource` and `FileContentSearchSource` are search sources like any other; list
them in `Search::route()` to find files and their content from the global search.
