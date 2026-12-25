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
        $lines = array_values($this->lines);

        return $lines === [] ? '' : Templates::render('code-block', ['firstLine' => $lines[0], 'furtherLines' => array_slice($lines, 1)]);
    }
}
