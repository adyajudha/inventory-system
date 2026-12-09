<?php

use App\Enums\ItemRequestStatus;
use App\Models\Category;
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

    $this->warehouse = Department::factory()->create(['name' => 'Warehouse']);
    $this->finance = Department::factory()->create(['name' => 'Finance']);

    $this->admin = User::factory()->create(['department_id' => $this->warehouse->id]);
    $this->admin->assignRole('admin');

    $this->employee = User::factory()->create(['department_id' => $this->warehouse->id]);
    $this->employee->assignRole('employee');

    $box = UnitOfMeasure::factory()->create(['name' => 'box']);
    $stationery = Category::factory()->create(['name' => 'Stationery']);
    $this->paper = Item::factory()->create(['name' => 'Copy paper', 'quantity' => 40, 'unit_of_measure_id' => $box->id, 'category_id' => $stationery->id]);
    $this->pens = Item::factory()->create(['name' => 'Ballpoint pens', 'quantity' => 15, 'unit_of_measure_id' => $box->id, 'category_id' => $stationery->id]);
});

/**
 * @param  array<int, array{0: Item, 1: int}>  $lines
 */
function reportRequest(ItemRequestStatus $status, Department $department, array $lines = [], ?string $requestedAt = null): ItemRequest
{
    $itemRequest = ItemRequest::factory()->create([
        'department_id' => $department->id,
        'status' => $status,
        'requested_at' => $requestedAt ?? now(),
    ]);

    foreach ($lines as [$item, $quantity]) {
        $itemRequest->lines()->create(['item_id' => $item->id, 'quantity' => $quantity]);
    }

    return $itemRequest;
}

it('lets admins open the report from the sidebar and the dashboard', function () {
    $this->actingAs($this->admin)
        ->get(route('dashboard'))
        ->assertSuccessful()
        ->assertSee('View request report')
        ->assertSee(route('admin.reports.index'));

    $this->get(route('admin.reports.index'))->assertSuccessful()->assertSee('Request Report');
});

it('forbids employees and hides the link from them', function () {
    $this->actingAs($this->employee)
        ->get(route('dashboard'))
        ->assertDontSee(route('admin.reports.index'));

    $this->get(route('admin.reports.index'))->assertForbidden();
});

it('summarises requests and issued quantities for the current month by default', function () {
    reportRequest(ItemRequestStatus::Approved, $this->warehouse, [[$this->paper, 5], [$this->pens, 2]]);
    reportRequest(ItemRequestStatus::Approved, $this->finance, [[$this->paper, 3]]);
    reportRequest(ItemRequestStatus::Rejected, $this->finance, [[$this->paper, 50]]);
    reportRequest(ItemRequestStatus::Pending, $this->warehouse, [[$this->pens, 1]]);
    reportRequest(ItemRequestStatus::Approved, $this->warehouse, [[$this->paper, 99]], now()->subMonths(2)->toDateTimeString());

    $this->actingAs($this->admin)
        ->get(route('admin.reports.index'))
        ->assertSuccessful()
        ->assertViewHas('statusCounts', fn ($counts) => $counts->sum() === 4
            && $counts['approved'] === 2 && $counts['rejected'] === 1 && $counts['pending'] === 1)
        ->assertViewHas('itemsIssued', fn ($rows) => $rows->pluck('total_issued', 'name')->map(fn ($total) => (int) $total)->all()
            === ['Copy paper' => 8, 'Ballpoint pens' => 2])
        ->assertViewHas('issuedByDepartment', fn ($rows) => $rows->pluck('total_issued', 'department')->map(fn ($total) => (int) $total)->all()
            === ['Warehouse' => 7, 'Finance' => 3])
        ->assertViewHas('itemRequests', fn ($requests) => $requests->total() === 4);
});

it('filters by period, department and status', function () {
    $old = reportRequest(ItemRequestStatus::Approved, $this->warehouse, [[$this->paper, 4]], '2026-01-10 09:00:00');
    reportRequest(ItemRequestStatus::Rejected, $this->warehouse, [], '2026-01-12 09:00:00');
    reportRequest(ItemRequestStatus::Approved, $this->finance, [[$this->paper, 6]], '2026-01-15 09:00:00');
    reportRequest(ItemRequestStatus::Approved, $this->warehouse, [[$this->paper, 9]], '2026-03-01 09:00:00');

    $this->actingAs($this->admin)
        ->get(route('admin.reports.index', [
            'from' => '2026-01-01',
            'to' => '2026-01-31',
            'department_id' => $this->warehouse->id,
            'status' => 'approved',
        ]))
        ->assertSuccessful()
        ->assertViewHas('statusCounts', fn ($counts) => $counts->sum() === 2)
        ->assertViewHas('itemsIssued', fn ($rows) => (int) $rows->sole()->total_issued === 4)
        ->assertViewHas('itemRequests', fn ($requests) => $requests->pluck('id')->all() === [$old->id]);
});

it('rejects an end date before the start date', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.reports.index', ['from' => '2026-02-01', 'to' => '2026-01-01']))
        ->assertSessionHasErrors('to');
});
