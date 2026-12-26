<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;
use Illuminate\Contracts\Support\Htmlable;

final readonly class Text extends Block
{
    public function __construct(public string|Htmlable $text) {}

    public function toHtml(): string
    {
        return Templates::render('text', ['text' => Templates::slot($this->text)]);
    }

    public function toCompactHtml(): string
    {
        return Templates::render('text-compact', ['text' => Templates::slot($this->text)]);
    }
}
