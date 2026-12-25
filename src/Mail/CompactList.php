<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

use CapeUi\Laravel\Mail\Markup\Layout;
use CapeUi\Laravel\Mail\Markup\Palette;

final readonly class CompactList extends Block
{
    /**
     * @param  list<ListRow>  $rows
     */
    public function __construct(public array $rows) {}

    public function toHtml(): string
    {
        if ($this->rows === []) {
            return '';
        }

        return Layout::TABLE.Palette::attributes('body', 'font-size:13px;line-height:20px;font-variant-numeric:tabular-nums').'>'
            .implode('', array_map($this->row(...), $this->rows))
            .'</table>';
    }

    private function row(ListRow $row): string
    {
        return '<tr valign="top"><td align="right" width="1" nowrap style="padding:3px 12px 3px 0"><b>'.e((string) $row->count).'</b></td>'
            .'<td style="padding:3px 0">'.e($row->name).'</td>'
            .'<td align="right"'.Palette::attributes('muted', 'padding:3px 0 3px 12px;word-break:normal').'>'.e($row->detail).'</td></tr>';
    }
}
