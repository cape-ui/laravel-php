<?php

declare(strict_types=1);

namespace CapeUi\Laravel\FileManager\Writers;

use CapeUi\Laravel\FileManager\Location;
use CapeUi\Laravel\FileManager\Models\File;
use CapeUi\Laravel\FileManager\Models\Folder;
use CapeUi\Laravel\FileManager\Services\FilePlacement;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ItemsWriter
{
    public function __construct(
        private readonly FolderWriter $folders,
        private readonly FilePlacement $placement,
    ) {}

    /**
     * @param  Collection<int, Folder>  $folders
     * @param  Collection<int, File>  $files
     */
    public function move(Collection $folders, Collection $files, Location $target): void
    {
        DB::transaction(function () use ($folders, $files, $target): void {
            // Moving a folder also moves what is selected inside it.
            $folders->each(fn (Folder $folder) => $this->folders->move($folder->refresh(), $target));
            $files->each(fn (File $file) => $this->placement->moveFile($file->refresh(), $target));
        });
    }

    /**
     * @param  Collection<int, Folder>  $folders
     * @param  Collection<int, File>  $files
     */
    public function moveIntoNewFolder(Collection $folders, Collection $files, Location $parent, Authenticatable $user): Folder
    {
        return DB::transaction(function () use ($folders, $files, $parent, $user): Folder {
            $folder = $this->folders->create(null, $parent, $user, 'New folder with items');
            $this->move($folders, $files, Location::of($folder));

            return $folder;
        });
    }
}
