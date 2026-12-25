<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Palette;
use Illuminate\Contracts\Support\Htmlable;

final readonly class Text extends Block
{
    public function __construct(public string|Htmlable $text) {}

    public function toHtml(): string
    {
        return '<p'.Palette::attributes('body', 'margin:0;font-size:14px;line-height:21px').'>'.e($this->text).'</p>';
    }
}
