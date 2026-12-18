<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Search;

use CapeUi\Laravel\Search\Contracts\RecentHitStore;
use CapeUi\Laravel\Search\Contracts\SearchSource;
use CapeUi\Laravel\Search\Http\RecentHitController;
use CapeUi\Laravel\Search\Http\SearchController;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class Search
{
    /**
     * @param  list<class-string<SearchSource>>  $sources
     * @param  class-string<RecentHitStore>|null  $recentStore
     */
    public static function route(string $uri, array $sources, ?string $recentStore = null): RoutingRoute
    {
        return Route::get($uri, SearchController::class)
            ->defaults(SearchController::SOURCES, $sources)
            ->defaults(RecentHitController::STORE, $recentStore);
    }

    /**
     * @param  class-string<RecentHitStore>  $recentStore
     */
    public static function recentRoute(string $uri, string $recentStore): RoutingRoute
    {
        return Route::post($uri, RecentHitController::class)->defaults(RecentHitController::STORE, $recentStore);
    }

    /**
     * @return array{searchUrl: string, recentUrl: ?string, recentKey: string, recentLimit: int}
     */
    public static function props(string $searchUrl, ?string $recentUrl = null, ?string $recentKey = null): array
    {
        return [
            'searchUrl' => $searchUrl,
            'recentUrl' => $recentUrl,
            'recentKey' => $recentKey ?? implode(':', array_filter(['cape-search:recent', Auth::id()], fn ($part): bool => $part !== null)),
            'recentLimit' => (int) config('cape.search.recent_limit'),
        ];
    }
}
