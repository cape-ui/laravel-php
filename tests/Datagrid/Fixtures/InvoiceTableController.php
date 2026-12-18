<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Tests\Datagrid\Fixtures;

use CapeUi\Laravel\Datagrid\Concerns\HandlesPreferences;
use CapeUi\Laravel\Datagrid\Concerns\HandlesViewProfiles;
use CapeUi\Laravel\Datagrid\Preferences\PreferenceSchema;
use CapeUi\Laravel\Datagrid\Preferences\PreferenceStore;
use CapeUi\Laravel\Datagrid\ViewProfiles\ViewProfileSchema;
use CapeUi\Laravel\Datagrid\ViewProfiles\ViewProfileStore;
use Illuminate\Routing\Controller;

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
        return new PreferenceStore('invoices', PreferenceSchema::make()->number('perPage', 10, 100, 30)->flag('dense'));
    }
}
