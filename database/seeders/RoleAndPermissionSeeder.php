<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Seed the three baseline roles and attach the permissions Shield has
     * generated so far. Safe to re-run after new Filament resources are
     * added, since Shield keeps generating new `{Ability}:{Entity}`
     * permissions that this seeder will pick up on the next run.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Custom ability beyond Shield's auto-generated CRUD permissions.
        Permission::firstOrCreate(['name' => 'Approve:ItemRequest', 'guard_name' => 'web']);

        Role::firstOrCreate(['name' => 'super_admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $employee = Role::firstOrCreate(['name' => 'employee']);

        // super_admin bypasses all authorization via Gate::before (config/filament-shield.php),
        // so it does not need any permissions explicitly synced.

        // Admin/Inventory Manager: everything except Shield's own Role management.
        $admin->syncPermissions(
            Permission::query()->where('name', 'not like', '%:Role')->get()
        );

        // Employee: submit and view their own item requests only. Row-level "own
        // records" scoping happens in ItemRequestResource::getEloquentQuery() and
        // ItemRequestPolicy; Approve/Delete/Restore etc. stay Admin/Super Admin only.
        $employee->syncPermissions(
            Permission::query()
                ->whereIn('name', ['ViewAny:ItemRequest', 'View:ItemRequest', 'Create:ItemRequest'])
                ->get()
        );
    }
}
