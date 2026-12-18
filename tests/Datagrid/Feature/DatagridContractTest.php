<?php

declare(strict_types=1);

use CapeUi\Laravel\Datagrid\Preferences\PreferenceSchema;
use CapeUi\Laravel\Datagrid\Preferences\PreferenceStore;

test('saving a view answers with the view and the complete list, and drops what the schema does not declare', function () {
    $this->actingAs($this->member());

    $this->postJson(route('invoices.views.store'), ['name' => 'Open this month', 'payload' => ['status' => 'open', 'secret' => 'x']])
        ->assertOk()
        ->assertJsonPath('data.profile.name', 'Open this month')
        ->assertJsonPath('data.profile.is_default', false)
        ->assertJsonPath('data.profile.payload', ['status' => 'open'])
        ->assertJsonCount(1, 'data.profiles');
});

test('at most one view per person and table is the default', function () {
    $this->actingAs($this->member());

    $first = $this->postJson(route('invoices.views.store'), ['name' => 'First', 'payload' => []])->json('data.profile.ref');
    $second = $this->postJson(route('invoices.views.store'), ['name' => 'Second', 'payload' => []])->json('data.profile.ref');

    $this->patchJson(route('invoices.views.update', $first), ['is_default' => true])->assertOk();
    $profiles = $this->patchJson(route('invoices.views.update', $second), ['is_default' => true])->assertOk()->json('data.profiles');

    expect(collect($profiles)->where('is_default', true)->pluck('name')->all())->toBe(['Second']);
});

test('only the owner may change or remove a view', function () {
    $this->actingAs($this->member());
    $ref = $this->postJson(route('invoices.views.store'), ['name' => 'Mine', 'payload' => []])->json('data.profile.ref');

    $this->actingAs($this->member('Other'));
    $this->patchJson(route('invoices.views.update', $ref), ['name' => 'Taken'])->assertForbidden();
    $this->deleteJson(route('invoices.views.destroy', $ref))->assertForbidden();
});

test('removing a view answers with the remaining list, and the limit per table is enforced', function () {
    $this->actingAs($this->member());

    $ref = $this->postJson(route('invoices.views.store'), ['name' => 'One', 'payload' => []])->json('data.profile.ref');
    $this->postJson(route('invoices.views.store'), ['name' => 'Two', 'payload' => []])->assertOk();
    $this->postJson(route('invoices.views.store'), ['name' => 'Three', 'payload' => []])->assertJsonValidationErrors('name');

    $this->deleteJson(route('invoices.views.destroy', $ref))->assertOk()->assertJsonCount(1, 'data.profiles')->assertJsonMissingPath('data.profile');
});

test('a preference is kept per person and refused when it does not fit the schema', function () {
    $user = $this->member();
    $this->actingAs($user);

    $this->putJson(route('invoices.preferences'), ['key' => 'perPage', 'value' => 50])->assertOk()->assertJsonPath('data.perPage', 50);
    $this->putJson(route('invoices.preferences'), ['key' => 'perPage', 'value' => 5000])->assertJsonValidationErrors('value');
    $this->putJson(route('invoices.preferences'), ['key' => 'unknown', 'value' => 1])->assertJsonValidationErrors('key');

    $store = new PreferenceStore('invoices', PreferenceSchema::make()->number('perPage', 10, 100, 30)->flag('dense'));

    expect($store->forUser($user->id))->toBe(['perPage' => 50, 'dense' => false]);
});
