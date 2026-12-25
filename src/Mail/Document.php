<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Layout;
use CapeUi\Laravel\Mail\Markup\Palette;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

final readonly class Document extends Block
{
    private const int WIDTH = 600;

    private const string FONT = "font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif";

    /**
     * @param  array<array-key, string|Htmlable|null>  $content
     */
    public function __construct(
        public string $title,
        public array $content,
        public ?string $preheader = null,
        public string|Htmlable|null $footer = null,
        public string $lang = 'en',
    ) {}

    public function toHtml(): string
    {
        return '<!DOCTYPE html><html lang="'.e($this->lang).'"><head>'.$this->head().'</head>'
            .'<body'.Palette::attributes('page', 'margin:0;padding:0;-webkit-text-size-adjust:100%').'>'
            .$this->preheader()
            .Layout::TABLE.Palette::attributes('page').'><tr><td align="center" style="padding:32px 16px;'.self::FONT.'">'
            .'<!--[if mso]><table role="presentation" width="'.self::WIDTH.'" cellpadding="0" cellspacing="0"><tr><td><![endif]-->'
            .'<div style="max-width:'.self::WIDTH.'px;text-align:left;'.Layout::BREAK_LONG_WORDS.'">'
            .Layout::stack([...$this->content, $this->footer()], 16)
            .'</div>'
            .'<!--[if mso]></td></tr></table><![endif]-->'
            .'</td></tr></table></body></html>';
    }

    private function head(): string
    {
        return '<meta charset="utf-8">'
            .'<meta name="viewport" content="width=device-width,initial-scale=1">'
            .'<meta name="format-detection" content="telephone=no,date=no,address=no,email=no,url=no">'
            .'<meta name="color-scheme" content="light dark">'
            .'<meta name="supported-color-schemes" content="light dark">'
            .'<title>'.e($this->title).'</title>'
            .'<style>:root{color-scheme:light dark;supported-color-schemes:light dark}</style>'
            .'<style>@media (prefers-color-scheme:dark){'.Palette::darkRules().'}'
            .'@media (max-width:480px){'.Columns::PHONE_RULES.'}</style>'
            ."<!--[if mso]><style>td,p,h1,h2,h3{font-family:'Segoe UI',Arial,sans-serif}.cape-code{font-family:Consolas,monospace}</style><![endif]-->";
    }

    private function preheader(): string
    {
        if ($this->preheader === null || $this->preheader === '') {
            return '';
        }

        // Without the invisible filler, inboxes continue the preview with the first words of the mail.
        return '<div style="display:none;max-height:0;overflow:hidden;mso-hide:all">'.e($this->preheader).str_repeat('&zwnj;&nbsp;', 100).'</div>';
    }

    private function footer(): ?Htmlable
    {
        return $this->footer === null || $this->footer === ''
            ? null
            : new HtmlString('<p'.Palette::attributes('soft', 'margin:0;padding-top:8px;font-size:12px;line-height:18px;text-align:center').'>'.e($this->footer).'</p>');
    }
}
