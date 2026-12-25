<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Palette;
use Illuminate\Contracts\Support\Htmlable;

final readonly class Header extends Block
{
    public function __construct(
        public string|Htmlable $title,
        public string|Htmlable|null $subtitle = null,
    ) {}

    public function toHtml(): string
    {
        $title = '<h1'.Palette::attributes('ink', 'margin:0;font-size:22px;line-height:29px;font-weight:700').'>'.e($this->title).'</h1>';

        return $this->subtitle === null
            ? $title
            : $title.'<p'.Palette::attributes('soft', 'margin:2px 0 0;font-size:14px;line-height:21px').'>'.e($this->subtitle).'</p>';
    }
}
