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
        return Templates::render('header', $this->view());
    }

    public function toCompactHtml(): string
    {
        return Templates::render('header-compact', $this->view());
    }

    /**
     * @return array<string, mixed>
     */
    private function view(): array
    {
        return ['title' => Templates::slot($this->title), 'subtitle' => Templates::slot($this->subtitle)];
    }
}
