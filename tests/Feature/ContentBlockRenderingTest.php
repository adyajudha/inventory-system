<?php

use App\Models\ContentBlock;
use App\Models\Department;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['features.content_blocks' => true]);

    $this->seed(DatabaseSeeder::class);

    $this->admin = User::factory()->create(['department_id' => Department::query()->firstOrFail()->id]);
    $this->admin->assignRole('admin');
});

it('finds a visible block by key and returns null for a missing one', function () {
    ContentBlock::query()->update(['is_visible' => false]);
    ContentBlock::factory()->create(['key' => 'known-key', 'is_visible' => true, 'body' => 'Hello']);

    expect(ContentBlock::findByKey('known-key'))->not->toBeNull()
        ->and(ContentBlock::findByKey('does-not-exist'))->toBeNull();
});

it('renders a visible dashboard banner on the dashboard page', function () {
    ContentBlock::query()->where('key', 'dashboard-banner')->update([
        'title' => 'Welcome',
        'body' => 'Announcement text goes here',
        'is_visible' => true,
    ]);

    $this->actingAs($this->admin)
        ->get('/admin')
        ->assertSuccessful()
        ->assertSee('Announcement text goes here');
});

it('does not render the banner when the content block is hidden', function () {
    ContentBlock::query()->where('key', 'dashboard-banner')->update([
        'body' => 'Should not appear',
        'is_visible' => false,
    ]);

    $this->actingAs($this->admin)
        ->get('/admin')
        ->assertSuccessful()
        ->assertDontSee('Should not appear');
});

it('renders the request page notice on the item requests list page', function () {
    ContentBlock::query()->where('key', 'request-page-notice')->update([
        'body' => 'Please only request what you need',
        'is_visible' => true,
    ]);

    $this->actingAs($this->admin)
        ->get('/admin/item-requests')
        ->assertSuccessful()
        ->assertSee('Please only request what you need');
});
