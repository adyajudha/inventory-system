<?php

use App\Enums\ItemRequestStatus;
use App\Models\Department;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\UnitOfMeasure;
use App\Models\User;
use App\Notifications\ItemRequestDecided;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['features.notifications' => true]);

    $this->seed(RoleAndPermissionSeeder::class);

    $this->admin = User::factory()->create(['department_id' => Department::factory()->create()->id]);
    $this->admin->assignRole('admin');

    $this->employee = User::factory()->create(['department_id' => Department::factory()->create()->id]);
    $this->employee->assignRole('employee');
});

it('opens the pending queue by default for approvers, with a count per status (F-15)', function () {
    $pending = ItemRequest::factory()->create();
    ItemRequest::factory()->approved()->create();
    ItemRequest::factory()->rejected()->count(2)->create();

    $this->actingAs($this->admin)
        ->get(route('admin.item-requests.index'))
        ->assertSuccessful()
        ->assertViewHas('status', 'pending')
        ->assertViewHas('itemRequests', fn ($itemRequests) => $itemRequests->pluck('id')->all() === [$pending->id])
        ->assertSee('aria-current="page"', false)
        ->assertSeeInOrder(['All', '4', 'Pending', '1', 'Approved', '1', 'Rejected', '2']);
});

it('filters the list by each status, and shows everything with all (F-15)', function (string $status, int $expected) {
    ItemRequest::factory()->create();
    ItemRequest::factory()->approved()->create();
    ItemRequest::factory()->rejected()->count(2)->create();

    $this->actingAs($this->admin)
        ->get(route('admin.item-requests.index', ['status' => $status]))
        ->assertSuccessful()
        ->assertViewHas('itemRequests', fn ($itemRequests) => $itemRequests->total() === $expected
            && ($status === 'all' || $itemRequests->every(fn ($itemRequest) => $itemRequest->status->value === $status)));
})->with([
    'pending' => ['pending', 1],
    'approved' => ['approved', 1],
    'rejected' => ['rejected', 2],
    'all' => ['all', 4],
]);

it('falls back to the default filter for an unknown status (F-15)', function () {
    ItemRequest::factory()->approved()->create();

    $this->actingAs($this->admin)
        ->get(route('admin.item-requests.index', ['status' => 'bogus']))
        ->assertSuccessful()
        ->assertViewHas('status', 'pending')
        ->assertViewHas('itemRequests', fn ($itemRequests) => $itemRequests->total() === 0);
});

it('shows employees all of their own requests by default, and counts only theirs (F-15)', function () {
    ItemRequest::factory()->create(['user_id' => $this->employee->id]);
    ItemRequest::factory()->rejected()->create(['user_id' => $this->employee->id]);
    ItemRequest::factory()->count(3)->create();

    $this->actingAs($this->employee)
        ->get(route('admin.item-requests.index'))
        ->assertSuccessful()
        ->assertViewHas('status', 'all')
        ->assertViewHas('itemRequests', fn ($itemRequests) => $itemRequests->total() === 2)
        ->assertViewHas('statusCounts', fn ($counts) => $counts->sum() === 2);
});

it('shows stock on hand to approvers and warns when a line exceeds it (F-15)', function () {
    $box = UnitOfMeasure::factory()->create(['name' => 'box']);
    $paper = Item::factory()->create(['name' => 'Copy paper', 'quantity' => 3, 'unit_of_measure_id' => $box->id]);
    $pens = Item::factory()->create(['name' => 'Pens', 'quantity' => 50, 'unit_of_measure_id' => $box->id]);
    $itemRequest = ItemRequest::factory()->create(['user_id' => $this->employee->id]);
    $itemRequest->lines()->createMany([
        ['item_id' => $paper->id, 'quantity' => 5],
        ['item_id' => $pens->id, 'quantity' => 2],
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.item-requests.show', $itemRequest))
        ->assertSuccessful()
        ->assertSee('In stock')
        ->assertSeeInOrder(['Copy paper', 'text-bg-danger', '3 box', 'Pens', '50 box'], false)
        ->assertSee('50 box')
        ->assertSee('1 item has less stock than requested');

    $this->actingAs($this->employee)
        ->get(route('admin.item-requests.show', $itemRequest))
        ->assertSuccessful()
        ->assertDontSee('In stock')
        ->assertDontSee('less stock than requested');
});

it('notifies the requester when their request is approved (F-19)', function () {
    Notification::fake();
    $item = Item::factory()->create(['quantity' => 10]);
    $itemRequest = ItemRequest::factory()->create(['user_id' => $this->employee->id]);
    $itemRequest->lines()->create(['item_id' => $item->id, 'quantity' => 2]);

    $this->actingAs($this->admin)
        ->post(route('admin.item-requests.approve', $itemRequest))
        ->assertSessionHas('success');

    Notification::assertSentTo($this->employee, ItemRequestDecided::class, function (ItemRequestDecided $notification) use ($itemRequest) {
        $data = $notification->toDatabase($this->employee);

        return $data['title'] === 'Your item request was approved'
            && $data['body'] === "Request #{$itemRequest->id} was approved by {$this->admin->name}."
            && $data['url'] === route('admin.item-requests.show', $itemRequest);
    });
    Notification::assertNotSentTo($this->admin, ItemRequestDecided::class);
});

it('notifies the requester with the reason when their request is rejected (F-19)', function () {
    Notification::fake();
    $itemRequest = ItemRequest::factory()->create(['user_id' => $this->employee->id]);

    $this->actingAs($this->admin)
        ->post(route('admin.item-requests.reject', $itemRequest), ['decision_notes' => 'Budget is frozen'])
        ->assertSessionHas('warning');

    Notification::assertSentTo($this->employee, ItemRequestDecided::class, function (ItemRequestDecided $notification) use ($itemRequest) {
        $data = $notification->toDatabase($this->employee);

        return $data['title'] === 'Your item request was rejected'
            && $data['body'] === "Request #{$itemRequest->id} was rejected by {$this->admin->name}: Budget is frozen";
    });
});

it('does not notify anyone when the decision fails or the approver decides their own request (F-19)', function () {
    Notification::fake();
    $item = Item::factory()->create(['quantity' => 1]);
    $shortRequest = ItemRequest::factory()->create(['user_id' => $this->employee->id]);
    $shortRequest->lines()->create(['item_id' => $item->id, 'quantity' => 5]);
    $ownRequest = ItemRequest::factory()->create(['user_id' => $this->admin->id]);

    $this->actingAs($this->admin)
        ->post(route('admin.item-requests.approve', $shortRequest))
        ->assertSessionHas('error');
    $this->actingAs($this->admin)
        ->post(route('admin.item-requests.reject', $ownRequest), ['decision_notes' => 'Changed my mind']);

    expect($ownRequest->fresh()->status)->toBe(ItemRequestStatus::Rejected);
    Notification::assertNotSentTo([$this->employee, $this->admin], ItemRequestDecided::class);
});

it('stores the decision in the requester\'s database notifications (F-19)', function () {
    $itemRequest = ItemRequest::factory()->create(['user_id' => $this->employee->id]);

    $this->actingAs($this->admin)
        ->post(route('admin.item-requests.reject', $itemRequest), ['decision_notes' => 'Duplicate']);

    $notification = $this->employee->notifications()->sole();
    expect($notification->type)->toBe(ItemRequestDecided::class)
        ->and($notification->data['title'])->toBe('Your item request was rejected');
});
