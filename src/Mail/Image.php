<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;

final readonly class Image extends Block
{
    public function __construct(
        public string $src,
        public string $alt,
        public int $width,
    ) {}

    public function toHtml(): string
    {
        return Templates::render('image', ['src' => $this->src, 'alt' => $this->alt, 'width' => $this->width]);
    }
}
