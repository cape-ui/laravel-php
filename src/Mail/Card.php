<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Layout;
use CapeUi\Laravel\Mail\Markup\Palette;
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
        return Layout::surface(Layout::stack([$this->titleRow(), ...$this->content, $this->footerRow()], 12));
    }

    private function titleRow(): ?Htmlable
    {
        if ($this->title === null && $this->badge === null) {
            return null;
        }

        $title = $this->title === null
            ? ''
            : '<h3'.Palette::attributes('ink', 'margin:0;font-size:16px;line-height:24px;font-weight:600').'>'.e($this->title).'</h3>';

        return new HtmlString($this->badge === null
            ? $title
            : Layout::TABLE.'><tr><td>'.$title.'</td><td align="right" valign="top" style="padding-left:12px">'.$this->badge->toHtml().'</td></tr></table>');
    }

    private function footerRow(): ?Htmlable
    {
        return $this->footer === null
            ? null
            : new HtmlString('<p'.Palette::attributes('muted', 'margin:0;font-size:12px;line-height:18px').'>'.e($this->footer).'</p>');
    }
}
