<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;
use Illuminate\Contracts\Support\Htmlable;

final readonly class Columns extends Block
{
    public const string PHONE_RULES = '.cape-column{display:block!important;width:100%!important;height:auto!important;padding:0!important}.cape-column+.cape-column{padding-top:16px!important}';

    public function __construct(
        public string|Htmlable $left,
        public string|Htmlable $right,
    ) {}

    public function toHtml(): string
    {
        return Templates::render('columns', ['left' => Templates::block($this->left), 'right' => Templates::block($this->right)]);
    }
}
