<?php

use App\Models\Category;
use App\Models\Department;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\StockMovement;
use App\Models\UnitOfMeasure;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RoleAndPermissionSeeder::class);

    $this->superAdmin = User::factory()->create(['department_id' => Department::factory()->create()->id]);
    $this->superAdmin->assignRole('super_admin');

    $this->employee = User::factory()->create(['department_id' => Department::factory()->create()->id]);
    $this->employee->assignRole('employee');
});

/**
 * Read one custom property or declaration value from public/css/app.css.
 */
function cssValue(string $pattern): string
{
    preg_match($pattern, file_get_contents(public_path('css/app.css')), $match);

    return $match[1] ?? '';
}

it('uses a primary colour with at least 4.5:1 contrast for buttons and links (F-07)', function () {
    $primary = cssValue('/--bs-primary:\s*(#[0-9a-f]{6})/i');
    $linkColour = cssValue('/--bs-link-color:\s*(#[0-9a-f]{6})/i');

    expect($primary)->toBe('#1b7423')
        ->and($linkColour)->toBe('#1b7423')
        ->and(contrastRatio('#ffffff', $primary))->toBeGreaterThanOrEqual(4.5)
        ->and(cssValue('/\.btn-primary\s*\{[^}]*--bs-btn-bg:\s*([^;]+);/'))->toBe('var(--brand-700)')
        ->and(cssValue('/\.pagination\s*\{[^}]*--bs-pagination-active-bg:\s*([^;]+);/'))->toBe('var(--brand-700)');
});

it('replaces browser confirm() dialogs with the shared confirmation modal (F-08)', function () {
    $views = collect(File::allFiles(resource_path('views')))->map(fn ($file) => $file->getContents())->implode("\n");
    expect($views)->not->toContain('confirm(');

    $category = Category::factory()->create();

    $this->actingAs($this->superAdmin)
        ->get(route('admin.categories.show', $category))
        ->assertSuccessful()
        ->assertSee('id="confirm-modal"', false)
        ->assertSee('data-confirm="Delete this category? This cannot be undone."', false)
        ->assertSee('data-confirm-variant="danger"', false);
});

it('summarises the request in the approval dialog and lets the reason panel confirm a rejection (F-08)', function () {
    $box = UnitOfMeasure::factory()->create(['name' => 'box']);
    $paper = Item::factory()->create(['name' => 'Copy paper', 'quantity' => 10, 'unit_of_measure_id' => $box->id]);
    $itemRequest = ItemRequest::factory()->create([
        'user_id' => $this->employee->id,
        'department_id' => $this->employee->department_id,
    ]);
    $itemRequest->lines()->create(['item_id' => $paper->id, 'quantity' => 3]);

    $response = $this->actingAs($this->superAdmin)
        ->get(route('admin.item-requests.show', $itemRequest))
        ->assertSuccessful()
        ->assertSee('data-confirm-title="Approve request #'.$itemRequest->id.'"', false)
        ->assertSee("{$this->employee->name} ({$this->employee->department->name}) asked for 3 box Copy paper.");

    expect(substr_count($response->getContent(), 'data-confirm='))->toBe(1);
});

it('names fields in plain words in validation messages (F-09)', function () {
    $this->actingAs($this->superAdmin)
        ->from(route('admin.items.create'))
        ->post(route('admin.items.store'), ['name' => '', 'quantity' => -1, 'minimum_quantity' => ''])
        ->assertSessionHasErrors([
            'category_id' => 'Please select a category.',
            'unit_of_measure_id' => 'Please select a unit of measure.',
            'minimum_quantity' => 'The minimum quantity field is required.',
        ]);

    $this->actingAs($this->superAdmin)
        ->post(route('admin.stock-movements.store'), ['quantity' => 1])
        ->assertSessionHasErrors([
            'item_id' => 'Please select an item.',
            'moved_at' => 'The date received field is required.',
        ]);

    $this->actingAs($this->superAdmin)
        ->post(route('admin.item-requests.reject', ItemRequest::factory()->create()), ['decision_notes' => ''])
        ->assertSessionHasErrors(['decision_notes' => 'Please give a reason for the rejection.']);

    config(['features.registration' => true]);
    $this->post(route('logout'));
    $this->post(route('register'), ['name' => 'New Person', 'email' => 'new@example.com', 'password' => 'password', 'password_confirmation' => 'password'])
        ->assertSessionHasErrors(['department_id' => 'Please select a department.']);
});

it('shows each validation message once, next to its field, under a one-line summary (F-10)', function () {
    $this->actingAs($this->superAdmin)
        ->from(route('admin.items.create'))
        ->followingRedirects()
        ->post(route('admin.items.store'), ['name' => '', 'quantity' => 5, 'minimum_quantity' => 1])
        ->assertSuccessful()
        ->assertSee('Please fix 3 fields below.')
        ->assertDontSee('Please fix the following')
        ->assertSeeTextInOrder(['Category', 'Please select a category.', 'Unit of measure', 'Please select a unit of measure.', 'Name', 'The name field is required.']);

    $item = Item::factory()->create();

    $response = $this->actingAs($this->employee)
        ->from(route('admin.item-requests.create'))
        ->followingRedirects()
        ->post(route('admin.item-requests.store'), [
            'lines' => [['item_id' => $item->id, 'quantity' => 1], ['item_id' => $item->id, 'quantity' => 2]],
        ])
        ->assertSuccessful()
        ->assertSee('Please fix 2 fields below.');

    // Both duplicated lines are restored and each is marked next to its own field.
    expect(substr_count($response->getContent(), 'Each item can only appear once per request.'))->toBe(2);
});

it('styles checked boxes and focus rings in brand green instead of Bootstrap blue (F-11)', function () {
    expect(cssValue('/--bs-focus-ring-color:\s*([^;]+);/'))->toBe('rgba(27, 116, 35, 0.25)')
        ->and(cssValue('/\.form-check-input:checked\s*\{[^}]*background-color:\s*([^;]+);/'))->toBe('var(--brand-700)')
        ->and(cssValue('/\.form-select:focus,\s*\.form-check-input:focus\s*\{[^}]*box-shadow:\s*([^;]+);/'))->toContain('rgba(27, 116, 35, 0.25)');
});

it('explains an empty stock chart instead of leaving the area blank (F-12)', function () {
    $this->actingAs($this->superAdmin)
        ->get(route('dashboard'))
        ->assertSuccessful()
        ->assertSee('No stock movements in the last 30 days.')
        ->assertSee('No items issued yet.');

    StockMovement::factory()->create(['moved_at' => now()->subDays(2)]);

    $this->actingAs($this->superAdmin)
        ->get(route('dashboard'))
        ->assertDontSee('No stock movements in the last 30 days.');
});

it('calls the stock pages Stock Movements everywhere (F-13)', function () {
    $this->actingAs($this->superAdmin)
        ->get(route('admin.stock-movements.index'))
        ->assertSuccessful()
        ->assertSee('<title>Stock Movements', false)
        ->assertSeeInOrder(['Stock', 'Stock Movements'])
        ->assertDontSee('Stock Adjustments');
});

it('hides Remove on the only request line and lets the template show it (F-14)', function () {
    $response = $this->actingAs($this->employee)
        ->get(route('admin.item-requests.create'))
        ->assertSuccessful();

    expect(substr_count($response->getContent(), 'text-decoration-none" hidden>Remove'))->toBe(1)
        ->and(substr_count($response->getContent(), 'data-remove-line'))->toBe(2)
        ->and(file_get_contents(public_path('js/app.js')))->toContain('button.hidden = lines.length === 1');
});

it('disables the submit button while a form is sent, on admin and guest pages (F-16)', function () {
    $script = file_get_contents(public_path('js/app.js'));

    expect($script)->toContain('function markSubmitting')
        ->toContain("'Saving…'")
        ->toContain('button.disabled = true');

    $this->get(route('login'))->assertSee('js/app.js', false);
    $this->actingAs($this->employee)->get(route('dashboard'))->assertSee('js/app.js', false);
});

it('shows a breadcrumb back to the list on detail, create and edit pages (F-17)', function () {
    $item = Item::factory()->create(['name' => 'Desk lamp']);
    $itemRequest = ItemRequest::factory()->create();
    $stockMovement = StockMovement::factory()->create();

    $pages = [
        [route('admin.items.show', $item), 'Items', route('admin.items.index'), 'Desk lamp'],
        [route('admin.items.edit', $item), 'Items', route('admin.items.index'), 'Edit'],
        [route('admin.items.create'), 'Items', route('admin.items.index'), 'New Item'],
        [route('admin.item-requests.show', $itemRequest), 'Item Requests', route('admin.item-requests.index'), 'Item Request #'.$itemRequest->id],
        [route('admin.stock-movements.show', $stockMovement), 'Stock Movements', route('admin.stock-movements.index'), 'Stock Movement #'.$stockMovement->id],
        [route('admin.roles.edit', Role::findByName('employee')), 'Roles', route('admin.roles.index'), 'employee'],
        [route('admin.users.edit', $this->employee), 'Users', route('admin.users.index'), $this->employee->name],
    ];

    foreach ($pages as [$url, $parentLabel, $parentUrl, $current]) {
        $this->actingAs($this->superAdmin)
            ->get($url)
            ->assertSuccessful()
            ->assertSee('aria-label="Breadcrumb"', false)
            ->assertSee('<a href="'.$parentUrl.'" class="text-decoration-none">'.$parentLabel.'</a>', false)
            ->assertSee('aria-current="page">'.e($current).'</li>', false);
    }

    $this->actingAs($this->superAdmin)
        ->get(route('admin.items.edit', $item))
        ->assertSee('<a href="'.route('admin.items.show', $item).'" class="text-decoration-none">Desk lamp</a>', false);

    $this->actingAs($this->superAdmin)
        ->get(route('admin.items.index'))
        ->assertDontSee('aria-label="Breadcrumb"', false);
});

it('orders My Recent Requests by newest id when request times are equal (F-18)', function () {
    $requestedAt = now()->subHour();
    $requests = ItemRequest::factory()->count(6)->create([
        'user_id' => $this->employee->id,
        'requested_at' => $requestedAt,
    ]);

    $this->actingAs($this->employee)
        ->get(route('dashboard'))
        ->assertSuccessful()
        ->assertViewHas('myRequests', fn ($myRequests) => $myRequests->pluck('id')->all() === $requests->pluck('id')->reverse()->take(5)->values()->all());
});
