<?php

use App\Models\Department;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RoleAndPermissionSeeder::class);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
});

it('lets an admin change an employee role and department', function () {
    $employee = User::factory()->create();
    $employee->assignRole('employee');
    $department = Department::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('admin.users.update', $employee), ['role' => 'admin', 'department_id' => $department->id])
        ->assertRedirect(route('admin.users.index'));

    expect($employee->fresh()->hasRole('admin'))->toBeTrue()
        ->and($employee->fresh()->department_id)->toBe($department->id);
});

it('prevents an admin from granting the super_admin role, including to themselves', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.users.update', $this->admin), ['role' => 'super_admin'])
        ->assertSessionHasErrors('role');

    expect($this->admin->fresh()->hasRole('super_admin'))->toBeFalse();
});

it('prevents an admin from editing a super_admin', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super_admin');

    $this->actingAs($this->admin)
        ->get(route('admin.users.edit', $superAdmin))
        ->assertForbidden();

    $this->actingAs($this->admin)
        ->put(route('admin.users.update', $superAdmin), ['role' => 'employee'])
        ->assertForbidden();

    expect($superAdmin->fresh()->hasRole('super_admin'))->toBeTrue();
});

it('lets a super_admin grant the super_admin role', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super_admin');

    $this->actingAs($superAdmin)
        ->put(route('admin.users.update', $this->admin), ['role' => 'super_admin'])
        ->assertRedirect(route('admin.users.index'));

    expect($this->admin->fresh()->hasRole('super_admin'))->toBeTrue();
});
