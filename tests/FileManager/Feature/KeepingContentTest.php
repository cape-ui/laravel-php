<?php

declare(strict_types=1);

use CapeUi\Laravel\FileManager\Http\FileManagerRoutes;
use CapeUi\Laravel\FileManager\Models\File;
use CapeUi\Laravel\FileManager\Models\Folder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function putOnShared(array $contents): void
{
    foreach ($contents as $path => $content) {
        Storage::disk('shared')->put($path, $content);
    }

    test()->artisan('cape:files-scan', ['volume' => 'shared'])->assertSuccessful();
}

/**
 * @return array<string, string|null>
 */
function contentsOn(string $volume): array
{
    return File::query()->where('volume', $volume)->orderBy('name')->get()
        ->mapWithKeys(fn (File $file): array => [$file->name => $file->mediaDisk()->get($file->path)])
        ->all();
}

function idsNamed(string ...$names): array
{
    return File::query()->whereIn('name', $names)->pluck('id')->all();
}

beforeEach(fn () => $this->actingAs($this->member()));

test('files of the same type keep their own content when moved from a direct volume', function () {
    putOnShared(['Projects/a.pdf' => 'first', 'Projects/b.pdf' => 'second']);

    $this->putJson(FileManagerRoutes::url('items.move'), ['files' => idsNamed('a.pdf', 'b.pdf'), 'target_volume' => 'files'])->assertOk();

    expect(contentsOn('files'))->toBe(['a.pdf' => 'first', 'b.pdf' => 'second'])
        ->and(Storage::disk('shared')->allFiles())->toBe([]);
});

test('files moved one after the other from the same folder keep their own content', function () {
    putOnShared(['Projects/a.pdf' => 'first', 'Projects/b.pdf' => 'second']);

    foreach (['a.pdf', 'b.pdf'] as $name) {
        $this->putJson(FileManagerRoutes::url('items.move'), ['files' => idsNamed($name), 'target_volume' => 'files'])->assertOk();
    }

    expect(contentsOn('files'))->toBe(['a.pdf' => 'first', 'b.pdf' => 'second']);
});

test('a whole folder keeps the content of every file on its way to another volume and back', function () {
    $contents = ['a.pdf' => 'first', 'b.pdf' => 'second', 'c.pdf' => 'third', 'd.pdf' => 'fourth'];
    putOnShared([
        'Projects/Customer/a.pdf' => 'first',
        'Projects/Customer/b.pdf' => 'second',
        'Projects/Customer/Drafts/c.pdf' => 'third',
        'Projects/Customer/Drafts/d.pdf' => 'fourth',
    ]);
    $customer = Folder::query()->where('name', 'Customer')->sole();

    foreach (['files', 'archive', 'shared'] as $volume) {
        $this->putJson(FileManagerRoutes::url('items.move'), ['folders' => [$customer->id], 'target_volume' => $volume])->assertOk();
        expect(contentsOn($volume))->toBe($contents);
    }

    expect(Storage::disk('filemanager')->allFiles())->toBe([])
        ->and(Storage::disk('archive')->allFiles())->toBe([]);
});

test('copies from a direct volume and their originals keep their own content', function () {
    putOnShared(['Projects/a.pdf' => 'first', 'Projects/b.pdf' => 'second']);

    $this->postJson(FileManagerRoutes::url('items.copy'), ['files' => idsNamed('a.pdf', 'b.pdf'), 'target_volume' => 'files'])->assertOk();

    expect(contentsOn('files'))->toBe(['a.pdf' => 'first', 'b.pdf' => 'second'])
        ->and(contentsOn('shared'))->toBe(['a.pdf' => 'first', 'b.pdf' => 'second']);
});

test('moved files keep their own content through the trash', function () {
    putOnShared(['Projects/a.pdf' => 'first', 'Projects/b.pdf' => 'second', 'Projects/c.pdf' => 'third']);
    [$a, $b, $c] = idsNamed('a.pdf', 'b.pdf', 'c.pdf');
    $this->putJson(FileManagerRoutes::url('items.move'), ['files' => [$a, $b, $c], 'target_volume' => 'files'])->assertOk();

    $this->deleteJson(FileManagerRoutes::url('items.destroy'), ['files' => [$a, $b]])->assertOk();
    $this->postJson(FileManagerRoutes::url('trash.restore'), ['files' => [$a]])->assertOk();
    $this->deleteJson(FileManagerRoutes::url('trash.purge'), ['files' => [$b]])->assertOk();

    expect(contentsOn('files'))->toBe(['a.pdf' => 'first', 'c.pdf' => 'third']);
});

test('a file restored on a direct volume never replaces another', function () {
    putOnShared(['Projects/Customer/offer.pdf' => 'trashed', 'Projects/offer.pdf' => 'other']);
    $customer = Folder::query()->where('name', 'Customer')->sole();
    $file = File::query()->where('folder_id', $customer->id)->sole();
    $this->deleteJson(FileManagerRoutes::url('items.destroy'), ['files' => [$file->id]])->assertOk();
    $this->deleteJson(FileManagerRoutes::url('items.destroy'), ['folders' => [$customer->id]])->assertOk();

    $this->postJson(FileManagerRoutes::url('trash.restore'), ['files' => [$file->id]])->assertOk();

    expect(contentsOn('shared'))->toBe(['offer 2.pdf' => 'trashed', 'offer.pdf' => 'other']);
});

test('deleting or moving a file that shares a directory with others leaves them alone', function () {
    $disk = Storage::disk('filemanager');
    $stored = fn (string $name, string $path): File => File::query()->create(['volume' => 'files', 'name' => $name, 'path' => $path, 'mime_type' => 'text/plain', 'size' => 1]);
    $disk->put('Projects/original.pdf', 'pdf');
    $disk->put('Projects/original.txt', 'txt');
    $disk->put('Projects/original.doc', 'doc');
    $disk->put('original.csv', 'csv');
    $pdf = $stored('a.pdf', 'Projects/original.pdf');
    $twin = $stored('b.pdf', 'Projects/original.pdf');
    $text = $stored('c.txt', 'Projects/original.txt');
    $stored('d.doc', 'Projects/original.doc');
    $table = $stored('e.csv', './original.csv');

    foreach ([$pdf, $table] as $file) {
        $this->deleteJson(FileManagerRoutes::url('items.destroy'), ['files' => [$file->id]])->assertOk();
        $this->deleteJson(FileManagerRoutes::url('trash.purge'), ['files' => [$file->id]])->assertOk();
    }
    $this->putJson(FileManagerRoutes::url('items.move'), ['files' => [$text->id], 'target_volume' => 'archive'])->assertOk();

    expect(contentsOn('files'))->toBe(['b.pdf' => 'pdf', 'd.doc' => 'doc'])
        ->and(contentsOn('archive'))->toBe(['c.txt' => 'txt'])
        ->and($disk->exists('original.csv'))->toBeFalse();

    $twin->forceDelete();
    expect($disk->allFiles())->toBe(['Projects/original.doc']);
});

test('volumes may share a disk', function () {
    config(['cape.filemanager.volumes.archive.disk' => 'filemanager']);
    $this->postJson(FileManagerRoutes::url('files.store'), ['files' => [UploadedFile::fake()->createWithContent('offer.txt', 'offer')]])->assertOk();

    $this->putJson(FileManagerRoutes::url('items.move'), ['files' => idsNamed('offer.txt'), 'target_volume' => 'archive'])->assertOk();

    expect(contentsOn('archive'))->toBe(['offer.txt' => 'offer']);
});

test('the originals stay when a move cannot be finished', function () {
    putOnShared(['Projects/a.pdf' => 'first', 'Projects/b.pdf' => 'second']);
    $target = Mockery::mock(Storage::disk('filemanager'));
    $target->shouldReceive('writeStream')->twice()->andReturnUsing(
        fn (string $path, $stream): bool => str_ends_with($path, '.pdf') && Storage::disk('archive')->writeStream($path, $stream),
        fn (): bool => false,
    );
    $target->shouldReceive('size')->andReturnUsing(fn (string $path): int => Storage::disk('archive')->size($path));
    Storage::set('filemanager', $target);

    $this->putJson(FileManagerRoutes::url('items.move'), ['files' => idsNamed('a.pdf', 'b.pdf'), 'target_volume' => 'files'])->assertServerError();

    expect(contentsOn('shared'))->toBe(['a.pdf' => 'first', 'b.pdf' => 'second']);
});

test('a folder selected together with a file inside moves both without a copy left over', function () {
    putOnShared(['Projects/Customer/offer.pdf' => 'offer']);
    $customer = Folder::query()->where('name', 'Customer')->sole();
    $items = ['folders' => [$customer->id], 'files' => idsNamed('offer.pdf')];

    $this->putJson(FileManagerRoutes::url('items.move'), [...$items, 'target_volume' => 'files'])->assertOk();
    expect(contentsOn('files'))->toBe(['offer.pdf' => 'offer']);

    $this->putJson(FileManagerRoutes::url('items.move'), ['files' => $items['files'], 'target_volume' => 'files', 'target_id' => $customer->id])->assertOk();
    $this->putJson(FileManagerRoutes::url('items.move'), [...$items, 'target_volume' => 'shared'])->assertOk();
    expect(contentsOn('shared'))->toBe(['offer.pdf' => 'offer'])
        ->and(Storage::disk('shared')->allFiles())->toBe(['Projects/offer.pdf']);
});
