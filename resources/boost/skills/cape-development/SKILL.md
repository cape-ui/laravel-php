---
name: cape-development
description: Build the Laravel side of a Cape UI view with cape-ui/laravel-php — a table's rows endpoint, saved views and preferences, the global search and its sources, the file manager's routes and page, HTML mails from ready-made blocks. Use whenever a Cape datagrid, search or file manager is added to a Laravel application, or an HTML mail is written, with Inertia, Laravel Islands or a separate frontend.
---

# The Laravel Side of Cape UI

Cape UI (`@cape-ui/cape-ui` on npm) is the interface. This package answers what its server-backed
components ask for. Read both halves before building:

- `node_modules/@cape-ui/cape-ui/AGENTS.md` — the components, the blocks to copy, the rules of a list.
- `node_modules/@cape-ui/cape-ui/docs/contracts/*.md` — what each component sends and expects.
- `vendor/cape-ui/laravel-php/docs/*.md` — every wiring snippet of this package.

## Rules

- The package registers nothing. Routes, the page, the disk, the schedule and the models are
  lines in the application. A feature that is not wired does not exist.
- Never rebuild what the package ships: saved views, preferences, the search endpoint, the
  file manager's 24 endpoints.
- Every value that arrives from the address bar is validated, in the endpoint and again
  where the page builds its starting state.
- Responses wrap their content in `data`. Messages stay in English.

## A table

Start the view from Cape's list view block (`node_modules/@cape-ui/cape-ui/src/blocks/vue/list-view/`).
The server side has three parts.

**1. Rows — the application's own endpoint.** The package does not build queries.

```php
public function rows(Request $request): JsonResponse
{
    $validated = $request->validate([
        'q' => ['nullable', 'string', 'max:100'],
        'status' => ['nullable', Rule::in(self::STATUSES)],
        'sort' => ['nullable', Rule::in(self::SORTABLE)],
        'dir' => ['nullable', Rule::in(['asc', 'desc'])],
        'page' => ['nullable', 'integer', 'min:1'],
        'perPage' => ['nullable', 'integer'],
    ]);

    $page = Invoice::query()
        ->when($validated['q'] ?? null, fn ($query, $q) => $query->where('number', 'like', "%{$q}%"))
        ->when($validated['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
        ->orderBy($validated['sort'] ?? 'created_at', $validated['dir'] ?? 'desc')
        ->paginate(PerPageEnum::sanitize((int) ($validated['perPage'] ?? PerPageEnum::DEFAULT)));

    return response()->json(['data' => [
        'rows' => $page->getCollection()->map(fn (Invoice $invoice) => $this->present($invoice)),
        'meta' => [
            'paginated' => true,
            'total' => $page->total(),
            'page' => $page->currentPage(),
            'perPage' => $page->perPage(),
            'lastPage' => $page->lastPage(),
            'from' => $page->firstItem() ?? 0,
            'to' => $page->lastItem() ?? 0,
        ],
    ]]);
}
```

`PerPageEnum` lives in `CapeUi\Laravel\Datagrid\Enums`. Anything else placed in `data`
reaches the view as `payload`: tab counts, aggregates.

**2. Saved views and preferences — two traits on the same controller.**

```php
use HandlesPreferences;
use HandlesViewProfiles;

protected function viewProfiles(): ViewProfileStore
{
    return new ViewProfileStore('invoices', ViewProfileSchema::make()
        ->text('q')->choice('status', self::STATUSES)
        ->choice('sort', self::SORTABLE)->choice('dir', ['asc', 'desc'])
        ->keyList('cols', self::COLUMNS));
}

protected function preferences(): PreferenceStore
{
    return new PreferenceStore('invoices', PreferenceSchema::make()->columns(self::COLUMNS)->choice('mode', ['table', 'cards'], 'table'));
}
```

```php
Route::get('invoices/rows', [InvoiceTableController::class, 'rows'])->name('invoices.rows');
Route::post('invoices/views', [InvoiceTableController::class, 'storeViewProfile'])->name('invoices.views.store');
Route::patch('invoices/views/{profile}', [InvoiceTableController::class, 'updateViewProfile'])->name('invoices.views.update');
Route::delete('invoices/views/{profile}', [InvoiceTableController::class, 'destroyViewProfile']);
Route::put('invoices/preferences', [InvoiceTableController::class, 'updatePreference'])->name('invoices.preferences');
```

The schema is not optional: a saved view is opened by other people through a link, and only
declared keys are stored. The two models named in `config/cape.php` are the application's;
their columns are listed in `docs/datagrid.md` of this package.

**3. The page — hands the view its starting state.**

```php
$views = $this->viewProfiles();

return Inertia::render('Invoices', [
    'title' => __('Invoices'),
    'dataUrl' => route('invoices.rows'),
    'viewStoreUrl' => route('invoices.views.store'),
    'viewUrl' => route('invoices.views.update', '__REF__'),
    'views' => $views->forUser($request->user()->id),
    'sharedView' => $request->filled('view') ? $views->shared($request->string('view')->value(), $request->user()->id) : null,
    'statuses' => collect(self::STATUSES)->map(fn ($status) => ['value' => $status, 'label' => __(ucfirst($status))]),
    'rememberedColumns' => $this->preferences()->forUser($request->user()->id)['columns'],
]);
```

The list view block emits `remember` with `{ key, value }`; send it to the preferences route.
With Laravel Islands the same array is the island's props; for a separate frontend return it
as JSON.

## Search

A class per kind of record implementing `SearchSource` (or extending `ScoutSource`), then
`Search::route()`, optionally `Search::recentRoute()` with a `RecentHitStore`, and
`Search::props()` for `GlobalSearch`. `isVisibleTo()` is the access rule of a source: hits of
a hidden source never leave the server.

## File manager

Publish and run the migrations, define the disk, set `FILEMANAGER_HASH_SALT`, then inside the
application's own route group: the page route named as `cape.filemanager.page_route` says,
and `FileManagerRoutes::register()`. `FileManagerPage::props($request)` is the complete prop
set of `FileManager`. Access: route middleware first, then `cape.filemanager.ability` and
the abilities per drive.

## Mail

An HTML mail is a `Document` from `CapeUi\Laravel\Mail` holding `Header`, `Heading`, `Columns`,
`StatTile`, `Card`, `Badge`, `CodeBlock`, `CompactList` and plain strings. A report with many
entries is a `Document` with `compact: true`, holding a `StatList` and a `ListGroup` of `ListEntry`
instead of tiles and cards. No Blade view:

```php
return new Content(htmlString: (new Document('Import report', [
    new Header('Import report', $period),
    new Card($file->name, new Badge($attempts, Variant::Danger), [$file->error, new CodeBlock($trace)]),
]))->toHtml());
```

Strings are escaped, blocks and `HtmlString` are not; never wrap text from outside in
`HtmlString`. Embed pictures and address them as `cid:<name>`, not as `data:`. Sending:
`docs/mail.md`. Every block and its parameters: `node_modules/@cape-ui/cape-ui/docs/mail.md`, or
<https://cape-ui.github.io/cape-ui/mail>; the constructors in `src/Mail` are the reference. Never edit
`resources/mail/templates.json`.

## The request client

Session routes need the CSRF token on every write. With Laravel Islands `withCape()` sets it
up; with Inertia or another Vue app pass `createHttpClient({ headers })` to the `cape`
plugin with the `X-XSRF-TOKEN` header read from the cookie. A 419 on a Cape request means
this step is missing.
