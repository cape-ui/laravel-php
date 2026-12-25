<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

final readonly class Image extends Block
{
    public function __construct(
        public string $src,
        public string $alt,
        public int $width,
    ) {}

    public function toHtml(): string
    {
        return '<img src="'.e($this->src).'" alt="'.e($this->alt).'" width="'.$this->width.'" style="display:block;width:100%;max-width:'.$this->width.'px;height:auto;border:0">';
    }
}
