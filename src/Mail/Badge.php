<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Palette;
use Illuminate\Contracts\Support\Htmlable;

final readonly class Badge extends Block
{
    public function __construct(
        public string|Htmlable $label,
        public Variant $variant = Variant::Neutral,
    ) {}

    public function toHtml(): string
    {
        return '<span'.Palette::attributes('badge-'.$this->variant->value, 'display:inline-block;padding:3px 10px;border-radius:999px;font-size:13px;line-height:20px;white-space:nowrap').'>'.e($this->label).'</span>';
    }
}
