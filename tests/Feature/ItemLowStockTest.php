<?php

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('is low stock when quantity is at or below minimum quantity', function () {
    $item = Item::factory()->create(['quantity' => 5, 'minimum_quantity' => 5]);

    expect($item->isLowStock())->toBeTrue();
});

it('is not low stock when quantity is above minimum quantity', function () {
    $item = Item::factory()->create(['quantity' => 20, 'minimum_quantity' => 5]);

    expect($item->isLowStock())->toBeFalse();
});

it('scopes low stock items only', function () {
    Item::factory()->create(['quantity' => 1, 'minimum_quantity' => 10]);
    Item::factory()->create(['quantity' => 50, 'minimum_quantity' => 10]);

    expect(Item::lowStock()->count())->toBe(1);
});
