<?php

declare(strict_types=1);

namespace CapeUi\Laravel\FileManager\Http;

use Illuminate\Support\Facades\Route;

class FileManagerRoutes
{
    /**
     * @var array<string, array{0: string, 1: string, 2: string}> endpoint name => [verb, uri, controller method]
     */
    private const array ENDPOINTS = [
        'contents' => ['get', 'contents', 'contents'],
        'search' => ['get', 'search', 'search'],
        'view' => ['put', 'view', 'saveView'],
        'preferences' => ['put', 'preferences', 'savePreferences'],
        'folders.index' => ['get', 'folders', 'folders'],
        'folders.store' => ['post', 'folders', 'storeFolder'],
        'folders.store-with-items' => ['post', 'folders/with-items', 'storeFolderWithItems'],
        'folders.rename' => ['put', 'folders/{folder}', 'renameFolder'],
        'items.move' => ['put', 'items/move', 'moveItems'],
        'items.copy' => ['post', 'items/copy', 'copyItems'],
        'items.estimate' => ['post', 'items/estimate', 'estimate'],
        'items.destroy' => ['delete', 'items', 'destroyItems'],
        'items.zip' => ['get', 'items/zip', 'zip'],
        'trash.index' => ['get', 'trash', 'trash'],
        'trash.restore' => ['post', 'trash/restore', 'restoreItems'],
        'trash.purge' => ['delete', 'trash/items', 'purgeItems'],
        'trash.empty' => ['delete', 'trash', 'emptyTrash'],
        'files.store' => ['post', 'files', 'storeFiles'],
        'files.show' => ['get', 'files/{file}', 'showFile'],
        'files.update' => ['put', 'files/{file}', 'updateFile'],
        'files.content' => ['get', 'files/{file}/content', 'content'],
        'files.thumbnail' => ['get', 'files/{file}/thumbnail', 'thumbnail'],
        'comments.store' => ['post', 'files/{file}/comments', 'storeComment'],
        'comments.destroy' => ['delete', 'comments/{comment}', 'destroyComment'],
    ];

    public static function register(): void
    {
        foreach (self::ENDPOINTS as $name => [$verb, $uri, $method]) {
            Route::{$verb}($uri, [FileManagerController::class, $method]);
        }
    }

    public static function url(string $name, mixed $parameters = []): string
    {
        return action([FileManagerController::class, self::ENDPOINTS[$name][2]], $parameters);
    }
}
