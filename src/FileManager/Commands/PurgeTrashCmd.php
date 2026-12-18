<?php

declare(strict_types=1);

namespace CapeUi\Laravel\FileManager\Commands;

use CapeUi\Laravel\FileManager\Services\Trash;
use Illuminate\Console\Command;

class PurgeTrashCmd extends Command
{
    protected $signature = 'cape:files-purge-trash';

    protected $description = 'Delete items that have been in the trash longer than filemanager.trash_days';

    public function handle(Trash $trash): int
    {
        $days = Trash::retentionDays();

        if ($days === null) {
            $this->info('The trash is kept until it is emptied by hand.');

            return self::SUCCESS;
        }

        $this->info($trash->purgeOlderThan($days).' items deleted.');

        return self::SUCCESS;
    }
}
