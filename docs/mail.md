# Mail

HTML mails in the look of Cape, from PHP classes: data in, HTML out, no view and no template of
your own.

What each block is for, the pictures and the limits of mail programs are described on
**[Mail](https://cape-ui.github.io/cape-ui/mail)** in the documentation of Cape. This page holds what is
particular to PHP.

```php
use CapeUi\Laravel\Mail\Badge;
use CapeUi\Laravel\Mail\Card;
use CapeUi\Laravel\Mail\CodeBlock;
use CapeUi\Laravel\Mail\Columns;
use CapeUi\Laravel\Mail\Document;
use CapeUi\Laravel\Mail\Header;
use CapeUi\Laravel\Mail\Heading;
use CapeUi\Laravel\Mail\Image;
use CapeUi\Laravel\Mail\StatTile;
use CapeUi\Laravel\Mail\Variant;

$html = (new Document(
    title: 'Import report',
    preheader: '2 of 48 files failed',
    content: [
        new Header('Import report', '12 May, 07:00 to 13 May, 07:00'),
        new Columns(
            new StatTile(48, 'Files', 'All suppliers'),
            new StatTile(2, 'Failed', 'Both from Northwind', Variant::Danger, new Image('cid:failed-per-hour', 'Failed files per hour', 252)),
        ),
        new Heading('Failed'),
        new Card(
            title: 'prices.csv',
            badge: new Badge('3 attempts', Variant::Danger),
            content: ['Column "price" is missing', new CodeBlock(['app/Imports/PriceImport.php:88', 'app/Jobs/ImportFile.php:41'])],
            footer: 'Northwind · 03:00',
        ),
    ],
    footer: 'Sent every morning at 07:00.',
))->toHtml();
```

## Classes

The classes of `CapeUi\Laravel\Mail` carry the names and parameters of the blocks, with a capital
first letter: `Document`, `Header`, `Heading`, `Text`, `Columns`, `StatTile`, `Image`, `Card`, `Badge`,
`CodeBlock`, `CompactList`, `StatList`, `ListGroup`, `ListEntry`. A row of a `CompactList` is a `ListRow`, a row of a
`StatList` a `StatRow`, a variant a case of `Variant`.

Every string is escaped. A block, and any other `Htmlable`, is taken as it is. Mark HTML of your own
with `new HtmlString('…')`, never with text from outside in it.

## A compact mail

`compact: true` puts a report with many entries on one surface:

```php
new Document('Import report', compact: true, content: [
    new Header('Import report', '12 May, 07:00 to 13 May, 07:00'),
    new StatList([
        new StatRow(2, 'FAILED', '1 supplier', Variant::Danger),
        new StatRow(0, 'SKIPPED'),
    ]),
    new ListGroup('NORTHWIND', detail: 'supplier', note: '1 file', content: [
        new ListEntry('prices.csv', new Badge('FAILED', Variant::Danger), 'last tried 03:00', '×3', [
            'Column "price" is missing',
            new CodeBlock(['app/Imports/PriceImport.php:88', 'app/Jobs/ImportFile.php:41']),
        ]),
    ]),
]);
```

`Badge`, `CodeBlock`, `CompactList` and strings are drawn smaller in it on their own.

## Sending

```php
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Symfony\Component\Mime\Email;

public function envelope(): Envelope
{
    return new Envelope(
        subject: 'Import report',
        using: [fn (Email $message) => $message->embed($this->chart, 'failed-per-hour', 'image/png')],
    );
}

public function content(): Content
{
    return new Content(htmlString: $this->document()->toHtml());
}
```

`cid:` in the image finds the embedded file by its name.

## Templates

The look comes from Cape: `resources/mail/templates.json` is a copy of `src/mail/templates.json` in
`cape-ui`, and is never edited here. With `cape-ui` checked out beside this repository:

```bash
composer mail-templates
```

The tests compare both, and check every class against the examples all languages share.
