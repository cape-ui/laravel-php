<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail\Markup;

/**
 * @internal
 */
final class Palette
{
    // Mail programs know neither CSS variables nor oklch, so these are the tokens of Cape's theme.css as plain colours.
    private const array ROLES = [
        'page' => ['background-color:#f3f4f6', 'background-color:#030712'],
        'surface' => ['background-color:#ffffff;border:1px solid #e5e7eb', 'background-color:#101828;border-color:rgba(255,255,255,.1)'],
        'inset' => ['background-color:#f9fafb', 'background-color:rgba(255,255,255,.05)'],

        'ink' => ['color:#101828', 'color:#f3f4f6'],
        'body' => ['color:#364153', 'color:#d1d5dc'],
        'soft' => ['color:#4a5565', 'color:#99a1af'],
        'muted' => ['color:#6a7282', 'color:#99a1af'],

        'figure-neutral' => ['color:#101828', 'color:#f3f4f6'],
        'figure-info' => ['color:#155dfc', 'color:#50a2ff'],
        'figure-success' => ['color:#007a55', 'color:#00d492'],
        'figure-warning' => ['color:#bb4d00', 'color:#ffb900'],
        'figure-danger' => ['color:#e7000b', 'color:#ff6467'],

        'badge-neutral' => ['background-color:#f3f4f6;color:#4a5565', 'background-color:#1e2939;color:#d1d5dc'],
        'badge-info' => ['background-color:#eff6ff;color:#1447e6', 'background-color:rgba(43,127,255,.15);color:#8ec5ff'],
        'badge-success' => ['background-color:#ecfdf5;color:#007a55', 'background-color:rgba(0,188,125,.15);color:#5ee9b5'],
        'badge-warning' => ['background-color:#fffbeb;color:#bb4d00', 'background-color:rgba(254,154,0,.15);color:#ffd230'],
        'badge-danger' => ['background-color:#fef2f2;color:#c10007', 'background-color:rgba(251,44,54,.15);color:#ffa2a2'],
    ];

    public static function attributes(string $role, string $style = ''): string
    {
        return ' class="cape-'.$role.'" style="'.implode(';', array_filter([self::ROLES[$role][0], $style])).'"';
    }

    public static function darkRules(): string
    {
        $rules = '';

        foreach (self::ROLES as $role => [, $dark]) {
            $rules .= '.cape-'.$role.'{'.str_replace(';', '!important;', $dark).'!important}';
        }

        return $rules;
    }
}
