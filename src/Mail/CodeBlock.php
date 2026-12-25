<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Layout;
use CapeUi\Laravel\Mail\Markup\Palette;

final readonly class CodeBlock extends Block
{
    private const string FONT = 'font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:12px;line-height:21px';

    /**
     * @param  list<string>  $lines
     */
    public function __construct(public array $lines) {}

    public function toHtml(): string
    {
        if ($this->lines === []) {
            return '';
        }

        $lines = array_map(e(...), $this->lines);
        $first = '<div'.Palette::attributes('ink').'>'.array_shift($lines).'</div>';
        $others = implode('', array_map(fn (string $line): string => '<div>'.$line.'</div>', $lines));

        return Layout::TABLE.Palette::attributes('inset', 'table-layout:fixed;border-radius:8px').'><tr><td'
            .str_replace('class="', 'class="cape-code ', Palette::attributes('muted', 'padding:9px 12px;'.self::FONT))
            .'>'.$first.$others.'</td></tr></table>';
    }
}
