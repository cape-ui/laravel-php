<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Templates;

final readonly class CompactList extends Block
{
    /**
     * @param  list<ListRow>  $rows
     */
    public function __construct(public array $rows) {}

    public function toHtml(): string
    {
        return $this->rows === [] ? '' : Templates::render('compact-list', ['rows' => array_map($this->row(...), array_values($this->rows))]);
    }

    /**
     * @return array<string, mixed>
     */
    private function row(ListRow $row): array
    {
        return ['count' => (string) $row->count, 'name' => Templates::slot($row->name), 'detail' => Templates::slot($row->detail)];
    }
}
