<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Tests\Browser;

use CapeUi\Laravel\Search\Contracts\RecentHitStore;
use CapeUi\Laravel\Search\SearchHit;
use Illuminate\Contracts\Auth\Authenticatable;

class SessionRecentHits implements RecentHitStore
{
    private const string KEY = 'recent-hits';

    public function recent(Authenticatable $user, int $limit): array
    {
        return array_map(fn (array $hit): SearchHit => new SearchHit(...$hit), array_slice(session(self::KEY, []), 0, $limit));
    }

    public function remember(Authenticatable $user, SearchHit $hit, int $limit): void
    {
        $kept = array_filter(session(self::KEY, []), fn (array $known): bool => $known['url'] !== $hit->url);

        session([self::KEY => array_slice([['title' => $hit->title, 'url' => $hit->url, 'subtitle' => $hit->subtitle, 'icon' => $hit->icon], ...$kept], 0, $limit)]);
    }
}
