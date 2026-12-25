# Search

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
