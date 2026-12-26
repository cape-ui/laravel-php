<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use Illuminate\Contracts\Support\Htmlable;
use Stringable;

abstract readonly class Block implements Htmlable, Stringable
{
    /**
     * How the block looks inside a compact mail or a group, where it differs.
     *
     * @internal
     */
    public function toCompactHtml(): string
    {
        return $this->toHtml();
    }

    public function __toString(): string
    {
        return $this->toHtml();
    }
}
