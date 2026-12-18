<?php

declare(strict_types=1);

namespace CapeUi\Laravel;

use CapeUi\Laravel\FileManager\Commands\ExtractFileTextCmd;
use CapeUi\Laravel\FileManager\Commands\MeasureImagesCmd;
use CapeUi\Laravel\FileManager\Commands\PurgeTrashCmd;
use CapeUi\Laravel\FileManager\Commands\ScanVolumesCmd;
use Illuminate\Support\ServiceProvider;

class CapeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/cape.php', 'cape');
    }

    public function boot(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([__DIR__.'/../config/cape.php' => config_path('cape.php')], 'cape-config');
        $this->publishesMigrations([__DIR__.'/../database/migrations/filemanager' => database_path('migrations')], 'cape-filemanager-migrations');
        $this->commands([ExtractFileTextCmd::class, MeasureImagesCmd::class, PurgeTrashCmd::class, ScanVolumesCmd::class]);
    }
}
