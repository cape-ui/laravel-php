<?php

declare(strict_types=1);

use CapeUi\Laravel\Mail\ListRow;
use CapeUi\Laravel\Mail\StatRow;
use CapeUi\Laravel\Mail\Variant;
use Illuminate\Support\HtmlString;

const SHARED_EXAMPLES = __DIR__.'/Fixtures/examples.json';

function builtExample(mixed $example): mixed
{
    if (! is_array($example)) {
        return $example;
    }

    if (array_is_list($example)) {
        return array_map(builtExample(...), $example);
    }

    $block = $example['block'] ?? null;
    $parameters = array_map(builtExample(...), array_diff_key($example, ['block' => true]));

    if (isset($parameters['variant'])) {
        $parameters['variant'] = Variant::from($parameters['variant']);
    }

    return match ($block) {
        null => isset($parameters['value']) ? new StatRow(...$parameters) : new ListRow(...$parameters),
        'html' => new HtmlString($parameters['value']),
        default => new ('CapeUi\\Laravel\\Mail\\'.ucfirst($block))(...$parameters),
    };
}

test('a block returns the HTML every language returns', function (array $example, string $html) {
    expect(builtExample($example)->toHtml())->toBe($html);
})->with(function () {
    foreach (json_decode(file_get_contents(SHARED_EXAMPLES), true, flags: JSON_THROW_ON_ERROR) as $shared) {
        yield $shared['name'] => [$shared['example'], $shared['html']];
    }
});

test('the templates and examples are those of Cape; `composer mail-templates` fetches them', function () {
    $cape = dirname(__DIR__, 3).'/cape-ui/src/mail/';

    if (! is_file($cape.'templates.json')) {
        $this->markTestSkipped('Needs a checkout of cape-ui beside this repository.');
    }

    expect(file_get_contents(dirname(__DIR__, 2).'/resources/mail/templates.json'))->toBe(file_get_contents($cape.'templates.json'))
        ->and(file_get_contents(SHARED_EXAMPLES))->toBe(file_get_contents($cape.'examples.json'));
});
