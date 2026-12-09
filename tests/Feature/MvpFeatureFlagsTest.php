<?php

use App\Models\ContentBlock;
use App\Models\Department;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\User;
use App\Notifications\ItemRequestDecided;
use App\Notifications\NewItemRequestSubmitted;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::factory()->create(['department_id' => Department::query()->firstOrFail()->id]);
    $this->admin->assignRole('admin');

    $this->employee = User::factory()->create(['department_id' => Department::query()->firstOrFail()->id]);
    $this->employee->assignRole('employee');
});

it('keeps notifications and content blocks off by default for MVP 1', function () {
    expect(config('features.registration'))->toBeFalse()
        ->and(config('features.notifications'))->toBeFalse()
        ->and(config('features.content_blocks'))->toBeFalse();
});

it('hides the notifications bell and the CMS menu', function () {
    $this->actingAs($this->admin)
        ->get(route('dashboard'))
        ->assertSuccessful()
        ->assertDontSee('aria-label="Notifications', false)
        ->assertDontSee(route('admin.content-blocks.index'))
        ->assertSee(route('admin.items.index'))
        ->assertSee(route('admin.item-requests.index'));
});

it('answers 404 for the hidden notification and content block routes', function () {
    $this->actingAs($this->admin);

    $this->post(route('admin.notifications.read-all'))->assertNotFound();
    $this->get(route('admin.content-blocks.index'))->assertNotFound();
    $this->get(route('admin.content-blocks.create'))->assertNotFound();
    $this->get(route('admin.content-blocks.edit', ContentBlock::query()->firstOrFail()))->assertNotFound();
});

it('sends no notifications when a request is submitted, approved or rejected', function () {
    Notification::fake();

    $item = Item::factory()->create(['quantity' => 10]);
    $approved = ItemRequest::factory()->create(['user_id' => $this->employee->id]);
    $approved->lines()->create(['item_id' => $item->id, 'quantity' => 2]);
    $rejected = ItemRequest::factory()->create(['user_id' => $this->employee->id]);

    $this->actingAs($this->admin)
        ->post(route('admin.item-requests.approve', $approved))
        ->assertSessionHas('success');
    $this->post(route('admin.item-requests.reject', $rejected), ['decision_notes' => 'Not needed'])
        ->assertSessionHas('warning');

    Notification::assertSentTimes(NewItemRequestSubmitted::class, 0);
    Notification::assertSentTimes(ItemRequestDecided::class, 0);
    expect($item->fresh()->quantity)->toBe(8);
});

it('hides self-registration from guests', function () {
    $this->get(route('login'))
        ->assertSuccessful()
        ->assertDontSee(route('register'));

    $this->get(route('register'))->assertNotFound();
    $this->post(route('register'), [
        'name' => 'New Person',
        'email' => 'new@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertNotFound();

    $this->assertGuest();
    expect(User::query()->where('email', 'new@example.com')->exists())->toBeFalse();
});

it('does not render content block banners', function () {
    ContentBlock::query()->where('key', 'dashboard-banner')->update([
        'body' => 'Hidden announcement',
        'is_visible' => true,
    ]);

    $this->actingAs($this->admin)
        ->get(route('dashboard'))
        ->assertSuccessful()
        ->assertDontSee('Hidden announcement');
});
