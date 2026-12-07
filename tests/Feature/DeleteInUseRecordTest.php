<?php

use App\Models\Category;
use App\Models\Department;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\ItemRequestLine;
use App\Models\StockMovement;
use App\Models\UnitOfMeasure;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RoleAndPermissionSeeder::class);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
});

it('refuses to delete a category that still has items', function () {
    $category = Category::factory()->create();
    Item::factory()->count(2)->create(['category_id' => $category->id]);

    $this->actingAs($this->admin)
        ->delete(route('admin.categories.destroy', $category))
        ->assertSessionHas('error', 'Category is still used by 2 item(s) and cannot be deleted.');

    expect(Category::query()->whereKey($category->id)->exists())->toBeTrue();
});

it('refuses to delete a unit of measure that still has items', function () {
    $unitOfMeasure = UnitOfMeasure::factory()->create();
    Item::factory()->create(['unit_of_measure_id' => $unitOfMeasure->id]);

    $this->actingAs($this->admin)
        ->delete(route('admin.unit-of-measures.destroy', $unitOfMeasure))
        ->assertSessionHas('error', 'Unit of measure is still used by 1 item(s) and cannot be deleted.');

    expect(UnitOfMeasure::query()->whereKey($unitOfMeasure->id)->exists())->toBeTrue();
});

it('refuses to delete a department that has item requests', function () {
    $department = Department::factory()->create();
    ItemRequest::factory()->create(['department_id' => $department->id]);

    $this->actingAs($this->admin)
        ->delete(route('admin.departments.destroy', $department))
        ->assertSessionHas('error', 'Department has 1 item request(s) and cannot be deleted.');

    expect(Department::query()->whereKey($department->id)->exists())->toBeTrue();
});

it('refuses to delete an item that has stock history or request lines', function (string $history) {
    $item = Item::factory()->create();

    match ($history) {
        'stock movement' => StockMovement::factory()->create(['item_id' => $item->id]),
        'request line' => ItemRequestLine::factory()->create(['item_id' => $item->id]),
    };

    $this->actingAs($this->admin)
        ->delete(route('admin.items.destroy', $item))
        ->assertSessionHas('error');

    expect(Item::query()->whereKey($item->id)->exists())->toBeTrue();
})->with(['stock movement', 'request line']);

it('deletes records that are not in use', function () {
    $category = Category::factory()->create();
    $unitOfMeasure = UnitOfMeasure::factory()->create();
    $department = Department::factory()->create();
    $item = Item::factory()->create();

    $this->actingAs($this->admin)->delete(route('admin.items.destroy', $item))->assertRedirect(route('admin.items.index'));
    $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $category))->assertRedirect(route('admin.categories.index'));
    $this->actingAs($this->admin)->delete(route('admin.unit-of-measures.destroy', $unitOfMeasure))->assertRedirect(route('admin.unit-of-measures.index'));
    $this->actingAs($this->admin)->delete(route('admin.departments.destroy', $department))->assertRedirect(route('admin.departments.index'));

    expect(Item::query()->whereKey($item->id)->exists())->toBeFalse()
        ->and(Category::query()->whereKey($category->id)->exists())->toBeFalse()
        ->and(UnitOfMeasure::query()->whereKey($unitOfMeasure->id)->exists())->toBeFalse()
        ->and(Department::query()->whereKey($department->id)->exists())->toBeFalse();
});
