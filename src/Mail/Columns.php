<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Layout;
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
        return Layout::TABLE.' style="table-layout:fixed"><tr>'
            .$this->column($this->left, 'padding-right:8px')
            .$this->column($this->right, 'padding-left:8px')
            .'</tr></table>';
    }

    private function column(string|Htmlable $content, string $gutter): string
    {
        return '<td class="cape-column" width="50%" height="1" valign="top" style="'.$gutter.'">'.Layout::block($content).'</td>';
    }
}
