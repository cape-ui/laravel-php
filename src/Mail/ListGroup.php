<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;
use Illuminate\Contracts\Support\Htmlable;

final readonly class ListGroup extends Block
{
    /**
     * @param  array<array-key, string|Htmlable|null>  $content
     */
    public function __construct(
        public string|Htmlable $title,
        public array $content,
        public string|Htmlable|null $detail = null,
        public string|Htmlable|null $note = null,
    ) {}

    public function toHtml(): string
    {
        $stack = Templates::stack($this->content, compact: true);

        return $stack['filled'] ? Templates::render('list-group', [
            'title' => Templates::slot($this->title),
            'detail' => Templates::slot($this->detail),
            'note' => Templates::slot($this->note),
            'rows' => $stack['rows'],
        ]) : '';
    }
}
