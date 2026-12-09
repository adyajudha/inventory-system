<?php

use App\Models\Department;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\UnitOfMeasure;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RoleAndPermissionSeeder::class);

    $this->admin = User::factory()->create(['department_id' => Department::factory()->create()->id]);
    $this->admin->assignRole('admin');

    $this->employee = User::factory()->create(['department_id' => Department::factory()->create()->id]);
    $this->employee->assignRole('employee');
});

/**
 * The opening tag of the form field with the given name, whatever the attribute order.
 */
function fieldTag(string $html, string $name): string
{
    preg_match('/<(?:input|select|textarea)\s[^>]*name="'.preg_quote($name, '/').'"[^>]*>/', $html, $match);

    return $match[0] ?? '';
}

it('gives secondary text at least 4.5:1 on white, the page background and low-stock rows', function () {
    preg_match('/--bs-secondary-color:\s*(#[0-9a-f]{6})/i', file_get_contents(public_path('css/app.css')), $match);

    expect($match[1] ?? null)->toBe('#565e64');

    foreach (['#ffffff', '#f8f9fa', '#f8d7da'] as $background) {
        expect(contrastRatio($match[1], $background))->toBeGreaterThanOrEqual(4.5);
    }
});

it('links each invalid field to its error message for screen readers', function () {
    $response = $this->actingAs($this->admin)
        ->from(route('admin.items.create'))
        ->followingRedirects()
        ->post(route('admin.items.store'), ['name' => '', 'quantity' => 1, 'minimum_quantity' => 1])
        ->assertSuccessful();

    $html = $response->getContent();

    expect(fieldTag($html, 'category_id'))->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="category_id-error"')
        ->toContain('class="form-select mt-1 is-invalid"')
        ->and($html)->toContain('<p id="category_id-error" class="mt-1 small text-danger">Please select a category.</p>')
        ->and(fieldTag($html, 'name'))->toContain('aria-describedby="name-error"')
        ->and($html)->toContain('<p id="name-error"');

    // A valid field is left alone.
    expect(fieldTag($html, 'quantity'))->not->toContain('aria-invalid');
});

it('announces required fields as text, not only with a red asterisk', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.items.create'))
        ->assertSee('<span class="text-danger" aria-hidden="true">*</span><span class="visually-hidden">(required)</span>', false);
});

it('labels the icon-only notification buttons', function () {
    config(['features.notifications' => true]);

    ItemRequest::factory()->count(2)->create(['user_id' => $this->employee->id]);

    $this->actingAs($this->admin)
        ->get(route('dashboard'))
        ->assertSuccessful()
        ->assertSee('aria-label="Notifications, 2 unread"', false)
        ->assertSee('title="Mark as read" aria-label="Mark as read"', false);

    $this->actingAs($this->employee)
        ->get(route('dashboard'))
        ->assertSee('aria-label="Notifications"', false);
});

it('restores every request line, with its own error, after a validation error', function () {
    $box = UnitOfMeasure::factory()->create(['name' => 'box']);
    $paper = Item::factory()->create(['name' => 'Copy paper', 'quantity' => 10, 'unit_of_measure_id' => $box->id]);
    $pens = Item::factory()->create(['name' => 'Pens', 'quantity' => 10, 'unit_of_measure_id' => $box->id]);

    $html = $this->actingAs($this->employee)
        ->from(route('admin.item-requests.create'))
        ->followingRedirects()
        ->post(route('admin.item-requests.store'), [
            'lines' => [
                '1700000000001' => ['item_id' => $paper->id, 'quantity' => 4],
                '1700000000002' => ['item_id' => $pens->id, 'quantity' => 0],
            ],
            'notes' => 'For the new starters',
        ])
        ->assertSuccessful()
        ->getContent();

    expect(substr_count(Str::before($html, '<template'), 'data-request-line '))->toBe(2)
        ->and($html)->toMatch('/value="'.$paper->id.'"[^>]*selected/')
        ->toMatch('/value="'.$pens->id.'"[^>]*selected/')
        ->toContain('<p id="lines-1700000000002-quantity-error"')
        ->toContain('For the new starters')
        ->not->toContain('text-decoration-none" hidden>Remove')
        ->and(fieldTag($html, 'lines[1700000000001][quantity]'))->toContain('value="4"')->not->toContain('aria-invalid')
        ->and(fieldTag($html, 'lines[1700000000002][quantity]'))->toContain('aria-describedby="lines-1700000000002-quantity-error"');
});

it('shows a single blank line with Remove hidden on a fresh request form', function () {
    $html = $this->actingAs($this->employee)
        ->get(route('admin.item-requests.create'))
        ->assertSuccessful()
        ->getContent();

    expect(substr_count(Str::before($html, '<template'), 'data-request-line '))->toBe(1)
        ->and(substr_count($html, 'text-decoration-none" hidden>Remove'))->toBe(1)
        ->and($html)->toContain('aria-label="Item"')
        ->toContain('aria-label="Quantity"');
});
