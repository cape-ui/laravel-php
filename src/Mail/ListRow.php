<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use Illuminate\Contracts\Support\Htmlable;

final readonly class ListRow
{
    public function __construct(
        public int|string $count,
        public string|Htmlable $name,
        public string|Htmlable|null $detail = null,
    ) {}
}
