<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

final readonly class Document extends Block
{
    /**
     * @param  array<array-key, string|Htmlable|null>  $content
     */
    public function __construct(
        public string $title,
        public array $content,
        public ?string $preheader = null,
        public string|Htmlable|null $footer = null,
        public string $lang = 'en',
        public bool $compact = false,
    ) {}

    public function toHtml(): string
    {
        return Templates::render('document', [
            'title' => $this->title,
            'lang' => $this->lang,
            'compact' => $this->compact,
            'preheader' => $this->preheader === null || $this->preheader === '' ? null : ['text' => $this->preheader],
            ...Templates::stack([...array_values($this->content), $this->footerRow()], $this->compact),
        ]);
    }

    private function footerRow(): ?Htmlable
    {
        return $this->footer === null || $this->footer === ''
            ? null
            : new HtmlString(Templates::render($this->compact ? 'document-footer-compact' : 'document-footer', ['footer' => Templates::slot($this->footer)]));
    }
}
