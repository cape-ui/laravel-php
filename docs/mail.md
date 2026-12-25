# Mail

Building blocks for HTML mails in the look of Cape. Each block is a class that takes data and
returns HTML with inline styles: no views, no template engine, no build, no files from outside.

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

## Text and HTML

Every string is escaped. A block placed in another block, and any other `Htmlable`, is taken as
it is. Mark HTML of your own with `new HtmlString('…')`, never with text from outside in it.

`content` of a document and a card takes strings, blocks and `null`. A string becomes a
paragraph, `null` and empty blocks are left out without a gap.

The blocks bring no words of their own; numbers and dates arrive formatted.

## Blocks

| Class | Parameters |
| --- | --- |
| `Document` | `title`, `content`, `preheader`, `footer`, `lang` (`en`) |
| `Header` | `title`, `subtitle` |
| `Heading` | `text` |
| `Text` | `text` |
| `Columns` | `left`, `right` |
| `StatTile` | `value`, `label`, `note`, `variant`, `image` |
| `Image` | `src`, `alt`, `width` in pixels |
| `Card` | `title`, `badge`, `content`, `footer` |
| `Badge` | `label`, `variant` |
| `CodeBlock` | `lines`, the first one stands out |
| `CompactList` | `rows`, a list of `ListRow` |
| `ListRow` | `count`, `name`, `detail` (a word or two) |

`Variant` is `Neutral` (default), `Info`, `Success`, `Warning` or `Danger`.

`Document` is the whole mail. The other blocks also work on their own inside a mail of yours;
they then take its font, and the dark mode and stacked columns, which live in the head of
`Document`, are missing.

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

`cid:failed-per-hour` in the image finds the embedded file by its name. Prefer this to `data:`
addresses: Gmail and Outlook do not show those, and they count towards the size of the mail.

## Mail programs

- Dark mode follows the reader's setting where the mail program supports it. Give pictures a
  transparent background and send them at twice their width.
- Columns stand below each other on a phone. Programs that ignore the rules in the head keep
  them side by side.
- The classic Outlook shows square corners, and badges without their padding.
- Gmail cuts a mail off at about 102 KB. Twenty cards with five lines of code each and a list
  of a hundred rows stay below 80 KB.
