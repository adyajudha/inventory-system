<?php

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['features.content_blocks' => true]);

    Role::firstOrCreate(['name' => 'super_admin']);

    $this->user = User::factory()->create();
    $this->user->assignRole('super_admin');
});

it('falls back to the default sort when given an unknown column or direction', function (string $uri) {
    $this->actingAs($this->user)
        ->get($uri.'?sort=does_not_exist&direction=sideways')
        ->assertSuccessful();
})->with([
    '/admin/categories',
    '/admin/content-blocks',
    '/admin/departments',
    '/admin/items',
    '/admin/item-requests',
    '/admin/stock-movements',
    '/admin/unit-of-measures',
]);

it('sorts by an allowed column and direction', function () {
    Item::factory()->create(['name' => 'Low', 'quantity' => 1]);
    Item::factory()->create(['name' => 'High', 'quantity' => 99]);

    $this->actingAs($this->user)
        ->get('/admin/items?sort=quantity&direction=desc')
        ->assertSuccessful()
        ->assertSeeInOrder(['High', 'Low']);
});
