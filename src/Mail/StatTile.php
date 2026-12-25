<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Layout;
use CapeUi\Laravel\Mail\Markup\Palette;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

final readonly class StatTile extends Block
{
    public function __construct(
        public int|string $value,
        public string|Htmlable $label,
        public string|Htmlable|null $note = null,
        public Variant $variant = Variant::Neutral,
        public ?Image $image = null,
    ) {}

    public function toHtml(): string
    {
        return Layout::surface(Layout::stack([new HtmlString($this->figure()), $this->image], 14));
    }

    private function figure(): string
    {
        $figure = '<p'.Palette::attributes('figure-'.$this->variant->value, 'margin:0;font-size:44px;line-height:48px;font-weight:700').'>'.e((string) $this->value).'</p>'
            .'<p'.Palette::attributes('ink', 'margin:0;font-size:14px;line-height:21px').'>'.e($this->label).'</p>';

        return $this->note === null
            ? $figure
            : $figure.'<p'.Palette::attributes('muted', 'margin:0;font-size:13px;line-height:20px').'>'.e($this->note).'</p>';
    }
}
