# Datagrid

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
