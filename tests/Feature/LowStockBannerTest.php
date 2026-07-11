<?php

use App\Models\Department;
use App\Models\Item;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::factory()->create(['department_id' => Department::query()->firstOrFail()->id]);
    $this->admin->assignRole('admin');
});

it('shows a warning banner when opening the items list with low-stock items', function () {
    Item::factory()->create(['quantity' => 2, 'minimum_quantity' => 10]);

    $this->actingAs($this->admin);

    $this->get('/admin/items')->assertSee('1 item(s) at or below minimum stock');
});

it('does not show the banner when no items are low on stock', function () {
    Item::factory()->create(['quantity' => 50, 'minimum_quantity' => 10]);

    $this->actingAs($this->admin);

    $this->get('/admin/items')->assertDontSee('item(s) at or below minimum stock');
});
