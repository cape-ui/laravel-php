<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;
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
        return Templates::render('stat-tile', Templates::stack([$this->figure(), $this->image]));
    }

    private function figure(): Htmlable
    {
        return new HtmlString(Templates::render('stat-figure-'.$this->variant->value, [
            'value' => (string) $this->value,
            'label' => Templates::slot($this->label),
            'note' => Templates::slot($this->note),
        ]));
    }
}
