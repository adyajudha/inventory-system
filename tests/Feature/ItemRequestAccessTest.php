<?php

use App\Filament\Resources\ItemRequests\ItemRequestResource;
use App\Models\ItemRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'employee']);
    foreach (['ViewAny:ItemRequest', 'View:ItemRequest', 'Create:ItemRequest'] as $permission) {
        Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
    }
    Role::findByName('employee')->syncPermissions(['ViewAny:ItemRequest', 'View:ItemRequest', 'Create:ItemRequest']);
});

it('only shows an employee their own item requests in the resource query', function () {
    $employee = User::factory()->create();
    $employee->assignRole('employee');
    $otherEmployee = User::factory()->create();
    $otherEmployee->assignRole('employee');

    $ownRequest = ItemRequest::factory()->create(['user_id' => $employee->id]);
    ItemRequest::factory()->create(['user_id' => $otherEmployee->id]);

    $this->actingAs($employee);

    $visibleIds = ItemRequestResource::getEloquentQuery()->pluck('id');

    expect($visibleIds)->toHaveCount(1)
        ->and($visibleIds->first())->toBe($ownRequest->id);
});

it('does not let an employee view another employee\'s item request by URL', function () {
    $employee = User::factory()->create();
    $employee->assignRole('employee');
    $otherEmployee = User::factory()->create();
    $otherEmployee->assignRole('employee');

    $othersRequest = ItemRequest::factory()->create(['user_id' => $otherEmployee->id]);

    // The record can't even be resolved outside the employee's own scoped
    // query (ItemRequestResource::getEloquentQuery()), so this 404s rather
    // than 403s. The ItemRequestPolicy::view() own-record check remains as
    // defense-in-depth for any code path that bypasses the scoped query.
    $this->actingAs($employee)
        ->get(ItemRequestResource::getUrl('view', ['record' => $othersRequest]))
        ->assertNotFound();
});
