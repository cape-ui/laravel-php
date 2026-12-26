<?php

declare(strict_types=1);

use CapeUi\Laravel\Mail\Badge;
use CapeUi\Laravel\Mail\Card;
use CapeUi\Laravel\Mail\CodeBlock;
use CapeUi\Laravel\Mail\Columns;
use CapeUi\Laravel\Mail\CompactList;
use CapeUi\Laravel\Mail\Document;
use CapeUi\Laravel\Mail\Header;
use CapeUi\Laravel\Mail\Heading;
use CapeUi\Laravel\Mail\Image;
use CapeUi\Laravel\Mail\ListEntry;
use CapeUi\Laravel\Mail\ListGroup;
use CapeUi\Laravel\Mail\ListRow;
use CapeUi\Laravel\Mail\StatList;
use CapeUi\Laravel\Mail\StatRow;
use CapeUi\Laravel\Mail\StatTile;
use CapeUi\Laravel\Mail\Text;
use CapeUi\Laravel\Mail\Variant;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

const HOSTILE = '<script>alert("x")</script>';

function textOf(Htmlable $block): string
{
    return trim(html_entity_decode(strip_tags(str_replace('<', ' <', $block->toHtml()))));
}

function documentOf(Htmlable $block): DOMDocument
{
    $document = new DOMDocument;
    $document->loadHTML('<?xml encoding="utf-8"?>'.$block->toHtml(), LIBXML_NOERROR);

    return $document;
}

test('text is escaped wherever it is placed', function (Htmlable $block) {
    expect($block->toHtml())
        ->not->toContain('<script>')
        ->toContain('&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;');
})->with([
    'document title' => fn () => new Document(HOSTILE, []),
    'document content' => fn () => new Document('Report', [HOSTILE]),
    'document preheader' => fn () => new Document('Report', [], preheader: HOSTILE),
    'document footer' => fn () => new Document('Report', [], footer: HOSTILE),
    'document language' => fn () => new Document('Report', [], lang: HOSTILE),
    'header title' => fn () => new Header(HOSTILE),
    'header subtitle' => fn () => new Header('Report', HOSTILE),
    'heading' => fn () => new Heading(HOSTILE),
    'text' => fn () => new Text(HOSTILE),
    'column' => fn () => new Columns(HOSTILE, 'Right'),
    'tile value' => fn () => new StatTile(HOSTILE, 'Errors'),
    'tile label' => fn () => new StatTile(1, HOSTILE),
    'tile note' => fn () => new StatTile(1, 'Errors', HOSTILE),
    'image address' => fn () => new Image(HOSTILE, 'Chart', 100),
    'image description' => fn () => new Image('cid:chart', HOSTILE, 100),
    'badge' => fn () => new Badge(HOSTILE),
    'card title' => fn () => new Card(HOSTILE),
    'card content' => fn () => new Card(content: [HOSTILE]),
    'card footer' => fn () => new Card(footer: HOSTILE),
    'first code line' => fn () => new CodeBlock([HOSTILE]),
    'further code line' => fn () => new CodeBlock(['app/A.php:1', HOSTILE]),
    'stat row value' => fn () => new StatList([new StatRow(HOSTILE, 'Errors')]),
    'stat row label' => fn () => new StatList([new StatRow(1, HOSTILE, variant: Variant::Danger)]),
    'stat row note' => fn () => new StatList([new StatRow(1, 'Errors', HOSTILE)]),
    'group title' => fn () => new ListGroup(HOSTILE, ['Text']),
    'group detail' => fn () => new ListGroup('Daily', ['Text'], detail: HOSTILE),
    'group note' => fn () => new ListGroup('Daily', ['Text'], note: HOSTILE),
    'group content' => fn () => new ListGroup('Daily', [HOSTILE]),
    'entry title' => fn () => new ListEntry(HOSTILE),
    'entry badge' => fn () => new ListEntry('Name', new Badge(HOSTILE)),
    'entry detail' => fn () => new ListEntry('Name', detail: HOSTILE),
    'entry count' => fn () => new ListEntry('Name', count: '×'.HOSTILE),
    'entry content' => fn () => new ListEntry('Name', content: [HOSTILE, new CodeBlock([HOSTILE])]),
    'compact document' => fn () => new Document('Report', [new Header(HOSTILE, HOSTILE), HOSTILE], footer: HOSTILE, compact: true),
    'compact list count' => fn () => new ListGroup('More', [new CompactList([new ListRow('×'.HOSTILE, 'Name')])]),
    'list count' => fn () => new CompactList([new ListRow(HOSTILE, 'Name')]),
    'list name' => fn () => new CompactList([new ListRow(1, HOSTILE)]),
    'list detail' => fn () => new CompactList([new ListRow(1, 'Name', HOSTILE)]),
]);

test('a block inside a block is escaped once', function () {
    $code = new CodeBlock(["Table 'orders' <missing>"]);
    $document = new Document('Report', [new Columns(new Card('Left', content: [$code]), 'Right')]);

    expect($document->toHtml())
        ->toContain($code->toHtml())
        ->not->toContain('&amp;');
});

test('ready-made HTML passes through when it is marked as such', function () {
    expect((new Text(new HtmlString('See <a href="https://example.test">the log</a>')))->toHtml())
        ->toContain('<a href="https://example.test">the log</a>');
});

test('invalid characters in foreign text do not swallow it', function () {
    expect((new Text("Broken \xC3 byte"))->toHtml())->toContain('Broken')->toContain('byte');
});

test('a card shows its parts in order', function () {
    $card = new Card('QueryException', new Badge('24 times', Variant::Danger), ['Table not found', new CodeBlock(['app/A.php:1', 'app/B.php:2'])], 'daily');

    expect(preg_split('/\s{2,}/', textOf($card)))->toBe(['QueryException', '24 times', 'Table not found', 'app/A.php:1', 'app/B.php:2', 'daily']);
});

test('parts left out leave no gap behind', function () {
    expect((new Card('Title', content: [null, '', new CodeBlock([]), new CompactList([])]))->toHtml())->toBe((new Card('Title'))->toHtml());
});

test('only the first line of a code block stands out', function () {
    $cells = (new DOMXPath(documentOf(new CodeBlock(['first', 'second', 'third']))))->query('//*[contains(@class, "cape-ink")]');

    expect($cells)->toHaveCount(1)->and($cells->item(0)->textContent)->toBe('first');
});

test('a tile carries its picture with address, description and width', function () {
    $tile = new StatTile(53, 'Errors', variant: Variant::Danger, image: new Image('cid:errors', 'Errors per hour', 252));
    $image = documentOf($tile)->getElementsByTagName('img')->item(0);

    expect($image->getAttribute('src'))->toBe('cid:errors')
        ->and($image->getAttribute('alt'))->toBe('Errors per hour')
        ->and($image->getAttribute('width'))->toBe('252');
});

test('two lines of code that spell a class and a method stay text', function () {
    expect(textOf(new CodeBlock(['app/A.php:1', 'DateTime', 'getLastErrors'])))->toContain('DateTime')->toContain('getLastErrors');
});

test('arrays with gaps in their keys are taken in order', function () {
    expect(textOf(new CodeBlock([3 => 'first', 7 => 'second'])))->toBe('first  second')
        ->and(textOf(new CompactList([4 => new ListRow(1, 'first'), 9 => new ListRow(2, 'second')])))->toContain('first')->toContain('second')
        ->and(textOf(new Card(content: [2 => 'first', 5 => 'second'])))->toContain('first')->toContain('second');
});

test('an entry shows its parts in order, and only its title when nothing else is given', function () {
    $entry = new ListEntry('QueryException', new Badge('ERROR', Variant::Danger), 'last seen 05:41', '×24', ['Table not found', new CodeBlock(['app/A.php:1'])]);

    expect(preg_split('/\s{2,}/', textOf($entry)))->toBe(['ERROR', 'QueryException', 'last seen 05:41', '× 24', 'Table not found', 'app/A.php:1'])
        ->and(textOf(new ListEntry('QueryException')))->toBe('QueryException');
});

test('a group without content is left out with its head', function () {
    expect((new ListGroup('DAILY', [null, '', new CompactList([])]))->toHtml())->toBe('');
});
