<?php

use App\Actions\ApproveItemRequestAction;
use App\Enums\ItemRequestStatus;
use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\ItemRequestLine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('decrements stock and records a stock movement when approved', function () {
    $item = Item::factory()->create(['quantity' => 20]);
    $itemRequest = ItemRequest::factory()->create();
    ItemRequestLine::factory()->create([
        'item_request_id' => $itemRequest->id,
        'item_id' => $item->id,
        'quantity' => 5,
    ]);
    $approver = User::factory()->create();

    app(ApproveItemRequestAction::class)->handle($itemRequest, $approver);

    expect($item->fresh()->quantity)->toBe(15)
        ->and($itemRequest->fresh()->status)->toBe(ItemRequestStatus::Approved)
        ->and($itemRequest->fresh()->decided_by)->toBe($approver->id);

    $movement = $item->stockMovements()->first();
    expect($movement)->not->toBeNull()
        ->and($movement->type)->toBe(StockMovementType::Out)
        ->and($movement->quantity)->toBe(5)
        ->and($movement->item_request_id)->toBe($itemRequest->id);
});

it('rolls back without changing stock when quantity is insufficient', function () {
    $item = Item::factory()->create(['quantity' => 2]);
    $itemRequest = ItemRequest::factory()->create();
    ItemRequestLine::factory()->create([
        'item_request_id' => $itemRequest->id,
        'item_id' => $item->id,
        'quantity' => 5,
    ]);
    $approver = User::factory()->create();

    expect(fn () => app(ApproveItemRequestAction::class)->handle($itemRequest, $approver))
        ->toThrow(InsufficientStockException::class);

    expect($item->fresh()->quantity)->toBe(2)
        ->and($itemRequest->fresh()->status)->toBe(ItemRequestStatus::Pending)
        ->and($item->stockMovements()->count())->toBe(0);
});
