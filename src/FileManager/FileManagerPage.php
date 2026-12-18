<?php

declare(strict_types=1);

namespace CapeUi\Laravel\FileManager;

use CapeUi\Laravel\FileManager\Http\FileManagerRoutes;
use CapeUi\Laravel\FileManager\Models\File;
use CapeUi\Laravel\FileManager\Models\Folder;
use CapeUi\Laravel\FileManager\Queries\FolderContentsQuery;
use CapeUi\Laravel\FileManager\Services\DirectScanner;
use CapeUi\Laravel\FileManager\State\PreferenceStore;
use CapeUi\Laravel\FileManager\State\ViewSettingStore;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class FileManagerPage
{
    private const string ID = '__ID__';

    public function __construct(
        private readonly FolderContentsQuery $contents,
        private readonly PreferenceStore $preferences,
        private readonly DirectScanner $scanner,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function props(Request $request): array
    {
        $user = $request->user();

        if (! FileManager::allows($user)) {
            throw new AccessDeniedHttpException;
        }

        $request->validate(['volume' => ['nullable', 'string', 'max:64'], 'folder' => ['nullable', 'integer'], 'file' => ['nullable', 'integer'], 'preview' => ['nullable', 'boolean']]);

        $volumes = FileManager::volumesFor($user);
        $volume = $volumes[$request->input('volume')] ?? reset($volumes) ?: throw new AccessDeniedHttpException;
        $file = $request->filled('file') ? File::query()->whereIn('volume', array_keys($volumes))->find($request->integer('file')) : null;

        if ($file !== null) {
            $volume = $file->volume();
        }

        $folder = $file?->folder ?? ($request->filled('folder') ? Folder::query()->where('volume', $volume->key)->find($request->integer('folder')) : null);
        $at = new Location($volume, $folder);
        $this->scanner->scanFolder($at);

        return $this->build($user, $at, $file, $request->boolean('preview'));
    }

    /**
     * @return array<string, mixed>
     */
    public function build(Authenticatable $user, Location $at, ?File $file, bool $preview = false): array
    {
        $withId = fn (string $name, string $parameter): string => FileManagerRoutes::url($name, [$parameter => self::ID]);

        return [
            'pageUrl' => FileManager::pageUrl(),
            'initial' => [
                'contents' => $this->contents->contents($at, $user),
                'fileId' => $file?->id,
                'preview' => $file !== null && $preview,
                'volumes' => $this->contents->tree($user),
            ],
            'tileSize' => ['min' => ViewSettingStore::MIN_TILE, 'max' => ViewSettingStore::MAX_TILE],
            'preferences' => $this->preferences->for($user),
            'mayTransfer' => FileManager::mayTransfer($user),
            'paneWidths' => PreferenceStore::limits(),
            'endpoints' => [
                'contents' => FileManagerRoutes::url('contents'),
                'search' => FileManagerRoutes::url('search'),
                'view' => FileManagerRoutes::url('view'),
                'preferences' => FileManagerRoutes::url('preferences'),
                'folders' => FileManagerRoutes::url('folders.index'),
                'foldersStore' => FileManagerRoutes::url('folders.store'),
                'foldersStoreWithItems' => FileManagerRoutes::url('folders.store-with-items'),
                'foldersRename' => $withId('folders.rename', 'folder'),
                'itemsMove' => FileManagerRoutes::url('items.move'),
                'itemsCopy' => FileManagerRoutes::url('items.copy'),
                'itemsEstimate' => FileManagerRoutes::url('items.estimate'),
                'itemsDestroy' => FileManagerRoutes::url('items.destroy'),
                'itemsZip' => FileManagerRoutes::url('items.zip'),
                'trash' => FileManagerRoutes::url('trash.index'),
                'trashRestore' => FileManagerRoutes::url('trash.restore'),
                'trashPurge' => FileManagerRoutes::url('trash.purge'),
                'trashEmpty' => FileManagerRoutes::url('trash.empty'),
                'filesStore' => FileManagerRoutes::url('files.store'),
                'filesShow' => $withId('files.show', 'file'),
                'filesUpdate' => $withId('files.update', 'file'),
                'commentsStore' => $withId('comments.store', 'file'),
                'commentsDestroy' => $withId('comments.destroy', 'comment'),
            ],
        ];
    }
}
