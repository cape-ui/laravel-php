<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;

final readonly class StatList extends Block
{
    /**
     * @param  list<StatRow>  $rows
     */
    public function __construct(public array $rows) {}

    public function toHtml(): string
    {
        $rows = array_values($this->rows);

        return $rows === [] ? '' : Templates::render('stat-list', ['rows' => array_map($this->row(...), $rows, array_keys($rows))]);
    }

    /**
     * @return array{html: string}
     */
    private function row(StatRow $row, int $index): array
    {
        return ['html' => Templates::render('stat-row-'.$row->variant->value, [
            'value' => (string) $row->value,
            'label' => Templates::slot($row->label),
            'note' => Templates::slot($row->note),
            'first' => $index === 0,
        ])];
    }
}
