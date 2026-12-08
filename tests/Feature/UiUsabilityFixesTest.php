<?php

use App\Models\Department;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\UnitOfMeasure;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RoleAndPermissionSeeder::class);
});

/**
 * WCAG 2.1 contrast ratio between two hex colours.
 */
function contrastRatio(string $foreground, string $background): float
{
    $luminance = function (string $hex): float {
        $channels = array_map(
            fn (string $pair): float => hexdec($pair) / 255,
            str_split(ltrim($hex, '#'), 2),
        );
        $linear = array_map(
            fn (float $channel): float => $channel <= 0.03928 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4,
            $channels,
        );

        return 0.2126 * $linear[0] + 0.7152 * $linear[1] + 0.0722 * $linear[2];
    };

    $lighter = max($luminance($foreground), $luminance($background));
    $darker = min($luminance($foreground), $luminance($background));

    return ($lighter + 0.05) / ($darker + 0.05);
}

it('shows the stock on hand and unit for each item on the request form (F-04)', function () {
    $employee = User::factory()->create(['department_id' => Department::factory()->create()->id]);
    $employee->assignRole('employee');
    $box = UnitOfMeasure::factory()->create(['name' => 'box']);
    $paper = Item::factory()->create(['name' => 'Copy paper', 'quantity' => 42, 'unit_of_measure_id' => $box->id]);
    Item::factory()->create(['name' => 'Retired stapler', 'is_active' => false]);

    $this->actingAs($employee)
        ->get(route('admin.item-requests.create'))
        ->assertSuccessful()
        ->assertSee('Copy paper — 42 box available')
        ->assertSee('value="'.$paper->id.'" data-stock="42" data-unit="box"', false)
        ->assertSee('data-stock-warning', false)
        ->assertDontSee('Retired stapler');
});

it('still accepts a request for more than the stock on hand, leaving the decision to approval (F-04)', function () {
    $employee = User::factory()->create(['department_id' => Department::factory()->create()->id]);
    $employee->assignRole('employee');
    $item = Item::factory()->create(['quantity' => 2]);

    $this->actingAs($employee)
        ->post(route('admin.item-requests.store'), [
            'lines' => [['item_id' => $item->id, 'quantity' => 5]],
        ])
        ->assertRedirect();

    expect(ItemRequest::query()->where('user_id', $employee->id)->count())->toBe(1);
});

it('shows the pending request count in a readable warning colour (F-05)', function () {
    $admin = User::factory()->create(['department_id' => Department::factory()->create()->id]);
    $admin->assignRole('admin');
    ItemRequest::factory()->create();

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertSuccessful()
        ->assertSee('fs-3 fw-semibold text-warning-emphasis', false)
        ->assertDontSee('fs-3 fw-semibold text-warning"', false);

    // Bootstrap 5.3 text-warning-emphasis is #664d03.
    expect(contrastRatio('#664d03', '#ffffff'))->toBeGreaterThanOrEqual(4.5);
});

it('gives sidebar group labels enough contrast against the white sidebar (F-06)', function () {
    $css = file_get_contents(public_path('css/app.css'));

    preg_match('/\.app-sidebar \.nav-group-label\s*\{[^}]*color:\s*(#[0-9a-fA-F]{6})/', $css, $match);

    expect($match)->not->toBeEmpty()
        ->and(contrastRatio($match[1], '#ffffff'))->toBeGreaterThanOrEqual(4.5);
});
