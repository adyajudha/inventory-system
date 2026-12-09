<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Entities with a standard viewAny/view/create/update/delete policy
     * (see app/Policies), each backed by a `{Ability}:{Entity}` permission.
     *
     * @var array<int, string>
     */
    private const CRUD_ENTITIES = [
        'Category',
        'ContentBlock',
        'Department',
        'Item',
        'ItemRequest',
        'Role',
        'StockMovement',
        'UnitOfMeasure',
    ];

    /**
     * @var array<int, string>
     */
    private const CRUD_ABILITIES = ['ViewAny', 'View', 'Create', 'Update', 'Delete'];

    /**
     * Seed the three baseline roles and the `{Ability}:{Entity}` permissions
     * used throughout app/Policies. Safe to re-run.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::CRUD_ENTITIES as $entity) {
            foreach (self::CRUD_ABILITIES as $ability) {
                Permission::firstOrCreate(['name' => "{$ability}:{$entity}", 'guard_name' => 'web']);
            }
        }

        // Custom ability beyond the standard CRUD permissions.
        Permission::firstOrCreate(['name' => 'Approve:ItemRequest', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'View:Report', 'guard_name' => 'web']);

        // User management (assign role/department) is Admin/Super Admin only.
        Permission::firstOrCreate(['name' => 'ViewAny:User', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'Update:User', 'guard_name' => 'web']);

        Role::firstOrCreate(['name' => 'super_admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $employee = Role::firstOrCreate(['name' => 'employee']);

        // super_admin bypasses all authorization via Gate::before (AppServiceProvider),
        // so it does not need any permissions explicitly synced.

        // Admin/Inventory Manager: everything except role management.
        $admin->syncPermissions(
            Permission::query()->where('name', 'not like', '%:Role')->get()
        );

        // Employee: submit and view their own item requests only. Row-level "own
        // records" scoping happens in ItemRequestController and ItemRequestPolicy;
        // Approve/Delete etc. stay Admin/Super Admin only.
        $employee->syncPermissions(
            Permission::query()
                ->whereIn('name', ['ViewAny:ItemRequest', 'View:ItemRequest', 'Create:ItemRequest'])
                ->get()
        );
    }
}
