<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

final readonly class Card extends Block
{
    /**
     * @param  array<array-key, string|Htmlable|null>  $content
     */
    public function __construct(
        public string|Htmlable|null $title = null,
        public ?Badge $badge = null,
        public array $content = [],
        public string|Htmlable|null $footer = null,
    ) {}

    public function toHtml(): string
    {
        return Templates::render('card', Templates::stack([$this->titleRow(), ...array_values($this->content), $this->footerRow()]));
    }

    private function titleRow(): ?Htmlable
    {
        return $this->title === null && $this->badge === null
            ? null
            : new HtmlString(Templates::render('card-title', ['title' => Templates::slot($this->title), 'badge' => Templates::slot($this->badge)]));
    }

    private function footerRow(): ?Htmlable
    {
        return $this->footer === null
            ? null
            : new HtmlString(Templates::render('card-footer', ['footer' => Templates::slot($this->footer)]));
    }
}
