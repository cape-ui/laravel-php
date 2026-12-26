<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

final readonly class ListEntry extends Block
{
    /**
     * @param  array<array-key, string|Htmlable|null>  $content
     */
    public function __construct(
        public string|Htmlable $title,
        public ?Badge $badge = null,
        public string|Htmlable|null $detail = null,
        public int|string|null $count = null,
        public array $content = [],
    ) {}

    public function toHtml(): string
    {
        return Templates::render('list-entry', Templates::stack([$this->titleRow(), ...array_values($this->content)], compact: true));
    }

    private function titleRow(): Htmlable
    {
        return new HtmlString(Templates::render('list-entry-title', [
            'title' => Templates::slot($this->title),
            'badge' => $this->badge === null ? null : ['text' => '', 'html' => $this->badge->toCompactHtml()],
            'detail' => Templates::slot($this->detail),
            'counted' => $this->count !== null,
            ...Templates::quantity($this->count),
        ]));
    }
}
