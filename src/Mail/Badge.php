<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;
use Illuminate\Contracts\Support\Htmlable;

final readonly class Badge extends Block
{
    public function __construct(
        public string|Htmlable $label,
        public Variant $variant = Variant::Neutral,
    ) {}

    public function toHtml(): string
    {
        return Templates::render('badge-'.$this->variant->value, ['label' => Templates::slot($this->label)]);
    }

    public function toCompactHtml(): string
    {
        return Templates::render('badge-compact-'.$this->variant->value, ['label' => Templates::slot($this->label)]);
    }
}
