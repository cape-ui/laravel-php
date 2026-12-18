<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Tests\Datagrid;

use CapeUi\Laravel\CapeServiceProvider;
use CapeUi\Laravel\Tests\Datagrid\Fixtures\InvoiceTableController;
use CapeUi\Laravel\Tests\Datagrid\Fixtures\TablePreference;
use CapeUi\Laravel\Tests\Datagrid\Fixtures\TableViewProfile;
use CapeUi\Laravel\Tests\Datagrid\Fixtures\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class DatagridTestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [CapeServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('cape.datagrid.view_profiles.model', TableViewProfile::class);
        $app['config']->set('cape.datagrid.view_profiles.max_per_section', 2);
        $app['config']->set('cape.datagrid.preferences.model', TablePreference::class);
    }

    protected function defineRoutes($router): void
    {
        $router->middleware(['web', 'auth'])->prefix('invoices')->name('invoices.')->group(function (): void {
            Route::post('views', [InvoiceTableController::class, 'storeViewProfile'])->name('views.store');
            Route::patch('views/{profile}', [InvoiceTableController::class, 'updateViewProfile'])->name('views.update');
            Route::delete('views/{profile}', [InvoiceTableController::class, 'destroyViewProfile'])->name('views.destroy');
            Route::put('preferences', [InvoiceTableController::class, 'updatePreference'])->name('preferences');
        });
    }

    protected function defineDatabaseMigrations(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('table_view_profiles', function (Blueprint $table): void {
            $table->id();
            $table->string('public_ref')->unique();
            $table->foreignId('user_id');
            $table->string('section');
            $table->string('name');
            $table->boolean('is_default')->default(false);
            $table->json('payload');
            $table->timestamps();
        });

        Schema::create('table_preferences', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id');
            $table->string('section');
            $table->string('key');
            $table->json('value');
            $table->timestamps();
            $table->unique(['user_id', 'section', 'key']);
        });
    }

    protected function member(string $name = 'Member'): User
    {
        return User::query()->create(['name' => $name, 'email' => uniqid().'@example.com', 'password' => 'secret']);
    }
}
