<?php

declare(strict_types=1);

namespace CapeUi\Laravel\FileManager\Commands;

use CapeUi\Laravel\FileManager\Jobs\ExtractFileTextJob;
use CapeUi\Laravel\FileManager\Models\File;
use CapeUi\Laravel\FileManager\Services\TextExtractor;
use Illuminate\Console\Command;

class ExtractFileTextCmd extends Command
{
    protected $signature = 'cape:files-extract-text {--all : Extract again for files that already have searchable text}';

    protected $description = 'Make the text inside stored files searchable';

    public function handle(TextExtractor $extractor): int
    {
        $count = 0;

        File::query()
            ->unless($this->option('all'), fn ($query) => $query->doesntHave('content'))
            ->each(function (File $file) use ($extractor, &$count): void {
                if ($extractor->supports($file)) {
                    ExtractFileTextJob::dispatchSync($file->id);
                    $count++;
                }
            });

        $this->info("Extracted text from {$count} files.");

        return self::SUCCESS;
    }
}
