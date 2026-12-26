<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail\Markup;

use CapeUi\Laravel\Mail\Block;
use CapeUi\Laravel\Mail\Text;
use Illuminate\Contracts\Support\Htmlable;
use Mustache\Engine;
use Mustache\Loader\ArrayLoader;

/**
 * @internal
 */
final class Templates
{
    private const string FILE = __DIR__.'/../../../resources/mail/templates.json';

    private static ?Engine $engine = null;

    /**
     * @param  array<string, mixed>  $view
     */
    public static function render(string $name, array $view): string
    {
        return self::engine()->render($name, $view);
    }

    /**
     * @return array{text: string, html: string}|null
     */
    public static function slot(string|Htmlable|null $value): ?array
    {
        return match (true) {
            $value === null => null,
            $value instanceof Htmlable => ['text' => '', 'html' => $value->toHtml()],
            default => ['text' => $value, 'html' => ''],
        };
    }

    public static function block(string|Htmlable|null $part, bool $compact = false): string
    {
        if ($part === null || $part === '') {
            return '';
        }

        $block = is_string($part) ? new Text($part) : $part;

        return $compact && $block instanceof Block ? $block->toCompactHtml() : $block->toHtml();
    }

    /**
     * A leading "×" stands back behind the number.
     *
     * @return array{sign: string|null, count: string}
     */
    public static function quantity(int|string|null $count): array
    {
        $text = (string) $count;

        return str_starts_with($text, '×') ? ['sign' => '×', 'count' => substr($text, strlen('×'))] : ['sign' => null, 'count' => $text];
    }

    /**
     * @param  array<array-key, string|Htmlable|null>  $parts
     * @return array{rows: list<array{html: string, first: bool}>, filled: bool}
     */
    public static function stack(array $parts, bool $compact = false): array
    {
        $blocks = array_values(array_filter(array_map(fn (string|Htmlable|null $part): string => self::block($part, $compact), $parts), fn (string $html): bool => $html !== ''));

        return [
            'rows' => array_map(fn (string $html, int $index): array => ['html' => $html, 'first' => $index === 0], $blocks, array_keys($blocks)),
            'filled' => $blocks !== [],
        ];
    }

    private static function engine(): Engine
    {
        return self::$engine ??= new Engine([
            'loader' => new ArrayLoader(json_decode(file_get_contents(self::FILE), true, flags: JSON_THROW_ON_ERROR)),
            'entity_flags' => ENT_QUOTES | ENT_SUBSTITUTE,
            // Two lines of foreign text may spell a class and one of its methods; only closures count as code.
            'strict_callables' => true,
        ]);
    }
}
