<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;

final readonly class CodeBlock extends Block
{
    /**
     * @param  list<string>  $lines
     */
    public function __construct(public array $lines) {}

    public function toHtml(): string
    {
        return $this->drawn('code-block');
    }

    public function toCompactHtml(): string
    {
        return $this->drawn('code-block-compact');
    }

    private function drawn(string $template): string
    {
        $lines = array_values($this->lines);

        return $lines === [] ? '' : Templates::render($template, ['firstLine' => $lines[0], 'furtherLines' => array_slice($lines, 1)]);
    }
}
