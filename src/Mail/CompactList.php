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
        return $this->drawn('compact-list', fn (ListRow $row): array => ['count' => (string) $row->count]);
    }

    public function toCompactHtml(): string
    {
        return $this->drawn('compact-list-compact', fn (ListRow $row): array => Templates::quantity($row->count));
    }

    /**
     * @param  callable(ListRow): array<string, string|null>  $count
     */
    private function drawn(string $template, callable $count): string
    {
        return $this->rows === [] ? '' : Templates::render($template, ['rows' => array_map(
            fn (ListRow $row): array => [...$count($row), 'name' => Templates::slot($row->name), 'detail' => Templates::slot($row->detail)],
            array_values($this->rows),
        )]);
    }
}
