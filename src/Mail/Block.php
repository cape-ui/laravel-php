<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use Illuminate\Contracts\Support\Htmlable;
use Stringable;

abstract readonly class Block implements Htmlable, Stringable
{
    public function __toString(): string
    {
        return $this->toHtml();
    }
}
