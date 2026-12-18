<?php

declare(strict_types=1);

namespace CapeUi\Laravel\FileManager\Commands;

use CapeUi\Laravel\FileManager\Models\File;
use CapeUi\Laravel\FileManager\Services\LocalCopy;
use CapeUi\Laravel\FileManager\Services\ThumbnailMaker;
use Illuminate\Console\Command;

class MeasureImagesCmd extends Command
{
    protected $signature = 'cape:files-measure-images';

    protected $description = 'Record size, capture date and camera of stored images that have none yet';

    public function handle(ThumbnailMaker $thumbnails, LocalCopy $copy): int
    {
        $count = 0;

        File::query()->where('mime_type', 'like', 'image/%')->whereNull('width')->each(function (File $file) use ($thumbnails, $copy, &$count): void {
            $dimensions = $copy->with($file, fn (string $path): array => $thumbnails->inspect($file, $path)) ?? [];

            if ($dimensions !== []) {
                $file->update($dimensions);
                $count++;
            }
        });

        $this->info("Measured {$count} images.");

        return self::SUCCESS;
    }
}
