<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Palette;
use Illuminate\Contracts\Support\Htmlable;

final readonly class Heading extends Block
{
    public function __construct(public string|Htmlable $text) {}

    public function toHtml(): string
    {
        return '<h2'.Palette::attributes('ink', 'margin:0;padding-top:12px;font-size:16px;line-height:24px;font-weight:700').'>'.e($this->text).'</h2>';
    }
}
