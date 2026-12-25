<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail\Markup;

use CapeUi\Laravel\Mail\Text;
use Illuminate\Contracts\Support\Htmlable;

/**
 * @internal
 */
final class Layout
{
    public const string TABLE = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"';

    public const string BREAK_LONG_WORDS = 'word-break:break-word';

    /**
     * @param  array<array-key, string|Htmlable|null>  $content
     */
    public static function stack(array $content, int $gap): string
    {
        $rows = '';

        foreach ($content as $part) {
            $html = self::block($part);

            if ($html === '') {
                continue;
            }

            $rows .= '<tr><td'.($rows === '' ? '' : ' style="padding-top:'.$gap.'px"').'>'.$html.'</td></tr>';
        }

        return $rows === '' ? '' : self::TABLE.'>'.$rows.'</table>';
    }

    public static function surface(string $html): string
    {
        return self::TABLE.' height="100%"'.Palette::attributes('surface', 'border-radius:20px;border-collapse:separate')
            .'><tr><td valign="top" style="padding:20px;'.self::BREAK_LONG_WORDS.'">'.$html.'</td></tr></table>';
    }

    public static function block(string|Htmlable|null $part): string
    {
        return match (true) {
            $part === null, $part === '' => '',
            $part instanceof Htmlable => $part->toHtml(),
            default => (new Text($part))->toHtml(),
        };
    }
}
