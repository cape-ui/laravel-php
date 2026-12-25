<p align="center">
  <a href="https://github.com/cape-ui/laravel-php">
    <img src="https://raw.githubusercontent.com/cape-ui/laravel-php/main/docs/logo.svg" alt="Laravel PHP Logo" width="200">
  </a>
</p>

<h1 align="center">Laravel PHP</h1>

<p align="center">
The Laravel backend for <a href="https://github.com/cape-ui/cape-ui">Cape UI</a>. Ready-made endpoints for the datagrid, the search and the file manager, and building blocks for mails.
</p>

<p align="center">
  <a href="https://packagist.org/packages/cape-ui/laravel-php"><img src="https://img.shields.io/packagist/v/cape-ui/laravel-php.svg?style=flat-square" alt="Latest Version on Packagist"></a>
  <a href="https://packagist.org/packages/cape-ui/laravel-php"><img src="https://img.shields.io/packagist/dt/cape-ui/laravel-php.svg?style=flat-square" alt="Total Downloads"></a>
  <a href="https://github.com/cape-ui/laravel-php/actions/workflows/tests.yml"><img src="https://img.shields.io/github/actions/workflow/status/cape-ui/laravel-php/tests.yml?branch=main&label=tests&style=flat-square" alt="GitHub Actions"></a>
  <a href="https://github.com/cape-ui/laravel-php/blob/main/LICENSE.md"><img src="https://img.shields.io/packagist/l/cape-ui/laravel-php.svg?style=flat-square" alt="License"></a>
</p>

---

Cape components describe the endpoints they need themselves. This package is one implementation of those contracts, not a requirement: an application may answer them with its own code instead, for one feature or for all of them.

## Highlights

- **Datagrid** — saved views and preferences per user, from two traits in your controller
- **Search** — one endpoint over any number of sources, each deciding who may see it, with optional Laravel Scout support
- **File manager** — drives, uploads, thumbnails, trash and text search, with Gate abilities for the page and each drive
- **Mail** — HTML mails in the look of Cape, put together from PHP classes without a template engine
- **Nothing happens on its own** — no routes, pages, migrations or schedule are registered; the application chooses the address, the middleware and the access rules
- **Works with any frontend setup** — Laravel Islands, Inertia or a separate frontend talking to an API

## Installation

```bash
composer require cape-ui/laravel-php
npm install @cape-ui/cape-ui
```

Optional, when the defaults do not fit:

```bash
php artisan vendor:publish --tag=cape-config
```

## A Quick Look

A source says what the global search finds and who may see it:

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

```php
use CapeUi\Laravel\Search\Search;

Route::middleware(['web', 'auth'])->group(function () {
    Search::route('search', [OrderSource::class])->name('search');
});
```

## Documentation

- **[Requests from the browser](docs/requests.md)** — the request client and the CSRF token
- **[Datagrid](docs/datagrid.md)** — saved views and preferences
- **[Search](docs/search.md)** — sources, remembered hits and icons
- **[File manager](docs/file-manager.md)** — setup, routes, access and upkeep
- **[Mail](docs/mail.md)** — building blocks for HTML mails

The components themselves: **[cape-ui.github.io/cape-ui](https://cape-ui.github.io/cape-ui/)**

For AI agents, `resources/boost/skills/cape-development/SKILL.md` is the guide to the Laravel side of a Cape view. Laravel Boost picks it up on its own.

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

## License

[MIT](LICENSE.md)
