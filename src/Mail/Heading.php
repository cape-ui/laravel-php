<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;
use Illuminate\Contracts\Support\Htmlable;

final readonly class Heading extends Block
{
    public function __construct(public string|Htmlable $text) {}

    public function toHtml(): string
    {
        return Templates::render('heading', ['text' => Templates::slot($this->text)]);
    }
}
