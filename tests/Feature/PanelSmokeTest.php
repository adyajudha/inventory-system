<?php

use App\Models\ContentBlock;
use App\Models\Department;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\ItemRequestLine;
use App\Models\StockMovement;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['features.notifications' => true, 'features.content_blocks' => true, 'features.registration' => true]);

    $this->seed(DatabaseSeeder::class);
});

it('renders the key admin panel pages for an admin user', function () {
    $admin = User::factory()->create(['department_id' => Department::query()->firstOrFail()->id]);
    $admin->assignRole('admin');

    $this->actingAs($admin);

    $this->get('/admin')->assertSuccessful();
    $this->get('/admin/departments')->assertSuccessful();
    $this->get('/admin/categories')->assertSuccessful();
    $this->get('/admin/unit-of-measures')->assertSuccessful();
    $this->get('/admin/items')->assertSuccessful();
    $this->get('/admin/item-requests')->assertSuccessful();
    $this->get('/admin/item-requests/create')->assertSuccessful();
    $this->get('/admin/stock-movements')->assertSuccessful();
    $this->get('/admin/stock-movements/create')->assertSuccessful();
});

it('renders the item request pages for an employee user', function () {
    $employee = User::factory()->create(['department_id' => Department::query()->firstOrFail()->id]);
    $employee->assignRole('employee');

    $this->actingAs($employee);

    $this->get('/admin')->assertSuccessful();
    $this->get('/admin/item-requests')->assertSuccessful();
    $this->get('/admin/item-requests/create')->assertSuccessful();
});

it('renders every admin index, create, show and edit page for a super admin', function () {
    $superAdmin = User::factory()->create(['department_id' => Department::query()->firstOrFail()->id]);
    $superAdmin->assignRole('super_admin');

    $item = Item::factory()->create();
    $itemRequest = ItemRequest::factory()->create(['user_id' => $superAdmin->id]);
    ItemRequestLine::factory()->create(['item_request_id' => $itemRequest->id, 'item_id' => $item->id]);
    $stockMovement = StockMovement::factory()->create(['item_id' => $item->id]);
    $employee = User::factory()->create();
    $employee->assignRole('employee');

    $this->actingAs($superAdmin);

    $pages = [
        route('dashboard'),
        route('admin.categories.index'), route('admin.categories.create'),
        route('admin.categories.show', $item->category), route('admin.categories.edit', $item->category),
        route('admin.unit-of-measures.index'), route('admin.unit-of-measures.create'),
        route('admin.unit-of-measures.show', $item->unitOfMeasure), route('admin.unit-of-measures.edit', $item->unitOfMeasure),
        route('admin.departments.index'), route('admin.departments.create'),
        route('admin.departments.show', $superAdmin->department_id), route('admin.departments.edit', $superAdmin->department_id),
        route('admin.items.index'), route('admin.items.create'),
        route('admin.items.show', $item), route('admin.items.edit', $item),
        route('admin.item-requests.index'), route('admin.item-requests.create'),
        route('admin.item-requests.show', $itemRequest),
        route('admin.stock-movements.index'), route('admin.stock-movements.create'),
        route('admin.stock-movements.show', $stockMovement),
        route('admin.content-blocks.index'), route('admin.content-blocks.create'),
        route('admin.content-blocks.show', ContentBlock::query()->firstOrFail()),
        route('admin.content-blocks.edit', ContentBlock::query()->firstOrFail()),
        route('admin.reports.index'),
        route('admin.users.index'), route('admin.users.edit', $employee),
        route('admin.roles.index'), route('admin.roles.edit', Role::findByName('employee')),
    ];

    foreach ($pages as $page) {
        $this->get($page)
            ->assertSuccessful()
            ->assertSee('Inventory')
            ->assertDontSee('BIIE');
    }
});

it('shows the Inventory brand without BIIE on the guest pages', function () {
    $this->get(route('login'))->assertSuccessful()->assertSee('Inventory')->assertDontSee('BIIE');
    $this->get(route('register'))->assertSuccessful()->assertSee('Inventory')->assertDontSee('BIIE');
});

it('renders list pagination with Bootstrap markup', function () {
    $admin = User::factory()->create(['department_id' => Department::query()->firstOrFail()->id]);
    $admin->assignRole('admin');
    Item::factory(16)->create();

    $this->actingAs($admin)
        ->get(route('admin.items.index'))
        ->assertSuccessful()
        ->assertSee('class="pagination', false)
        ->assertSee('page-link', false)
        ->assertDontSee('relative inline-flex', false);
});

it('renders the sidebar as an offcanvas menu with a toggle for small screens', function () {
    $admin = User::factory()->create(['department_id' => Department::query()->firstOrFail()->id]);
    $admin->assignRole('admin');

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertSuccessful()
        ->assertSee('id="app-sidebar" class="app-sidebar offcanvas-lg offcanvas-start', false)
        ->assertSee('data-bs-toggle="offcanvas" data-bs-target="#app-sidebar"', false)
        ->assertSee('aria-label="Open menu"', false);
});
