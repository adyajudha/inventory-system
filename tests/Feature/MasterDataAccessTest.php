<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('allows a user with permission to view the departments resource', function () {
    Permission::firstOrCreate(['name' => 'ViewAny:Department', 'guard_name' => 'web']);
    $role = Role::firstOrCreate(['name' => 'admin']);
    $role->givePermissionTo('ViewAny:Department');

    $user = User::factory()->create();
    $user->assignRole('admin');

    $this->actingAs($user)->get('/admin/departments')->assertSuccessful();
});

it('forbids a user without permission from viewing the departments resource', function () {
    Role::firstOrCreate(['name' => 'employee']);

    $user = User::factory()->create();
    $user->assignRole('employee');

    $this->actingAs($user)->get('/admin/departments')->assertForbidden();
});

it('lets a super_admin bypass authorization entirely', function () {
    Role::firstOrCreate(['name' => 'super_admin']);

    $user = User::factory()->create();
    $user->assignRole('super_admin');

    $this->actingAs($user)->get('/admin/departments')->assertSuccessful();
});
