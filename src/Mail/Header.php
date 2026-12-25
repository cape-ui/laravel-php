<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;
use Illuminate\Contracts\Support\Htmlable;

final readonly class Header extends Block
{
    public function __construct(
        public string|Htmlable $title,
        public string|Htmlable|null $subtitle = null,
    ) {}

    public function toHtml(): string
    {
        return Templates::render('header', ['title' => Templates::slot($this->title), 'subtitle' => Templates::slot($this->subtitle)]);
    }
}
