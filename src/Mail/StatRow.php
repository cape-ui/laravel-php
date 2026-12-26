<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use Illuminate\Contracts\Support\Htmlable;

final readonly class StatRow
{
    public function __construct(
        public int|string $value,
        public string|Htmlable $label,
        public string|Htmlable|null $note = null,
        public Variant $variant = Variant::Neutral,
    ) {}
}
