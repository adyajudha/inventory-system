<?php

use App\Enums\ItemRequestStatus;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\ItemRequestLine;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RoleAndPermissionSeeder::class);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
});

it('rejects a new request that lists the same item twice', function () {
    $employee = User::factory()->create();
    $employee->assignRole('employee');
    $item = Item::factory()->create(['is_active' => true]);

    $this->actingAs($employee)
        ->post(route('admin.item-requests.store'), [
            'lines' => [
                ['item_id' => $item->id, 'quantity' => 2],
                ['item_id' => $item->id, 'quantity' => 3],
            ],
        ])
        ->assertSessionHasErrors('lines.1.item_id');

    expect(ItemRequest::query()->count())->toBe(0);
});

it('deducts stock only once when a request is approved twice', function () {
    $item = Item::factory()->create(['quantity' => 20]);
    $itemRequest = ItemRequest::factory()->create();
    ItemRequestLine::factory()->create([
        'item_request_id' => $itemRequest->id,
        'item_id' => $item->id,
        'quantity' => 5,
    ]);

    $this->actingAs($this->admin)
        ->post(route('admin.item-requests.approve', $itemRequest))
        ->assertSessionHas('success');

    $this->actingAs($this->admin)
        ->post(route('admin.item-requests.approve', $itemRequest))
        ->assertSessionHas('error', 'This request has already been decided.');

    expect($item->fresh()->quantity)->toBe(15)
        ->and($item->stockMovements()->count())->toBe(1);
});

it('does not reject a request that has already been approved', function () {
    $item = Item::factory()->create(['quantity' => 20]);
    $itemRequest = ItemRequest::factory()->create();
    ItemRequestLine::factory()->create([
        'item_request_id' => $itemRequest->id,
        'item_id' => $item->id,
        'quantity' => 5,
    ]);

    $this->actingAs($this->admin)->post(route('admin.item-requests.approve', $itemRequest));

    $this->actingAs($this->admin)
        ->post(route('admin.item-requests.reject', $itemRequest), ['decision_notes' => 'Too late'])
        ->assertSessionHas('error', 'This request has already been decided.');

    expect($itemRequest->fresh()->status)->toBe(ItemRequestStatus::Approved)
        ->and($itemRequest->fresh()->decision_notes)->toBeNull();
});

it('rejects a pending request', function () {
    $itemRequest = ItemRequest::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('admin.item-requests.reject', $itemRequest), ['decision_notes' => 'Not needed'])
        ->assertSessionHas('warning', 'Request rejected.');

    $itemRequest->refresh();

    expect($itemRequest->status)->toBe(ItemRequestStatus::Rejected)
        ->and($itemRequest->decided_by)->toBe($this->admin->id)
        ->and($itemRequest->decision_notes)->toBe('Not needed');
});
