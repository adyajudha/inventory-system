<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed one test user per role, for local manual testing only.
     */
    public function run(): void
    {
        $department = Department::query()->first() ?? Department::factory()->create();

        $superAdmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'department_id' => $department->id,
        ]);
        $superAdmin->assignRole('super_admin');

        $admin = User::factory()->create([
            'name' => 'Inventory Manager',
            'email' => 'admin@example.com',
            'department_id' => $department->id,
        ]);
        $admin->assignRole('admin');

        $employee = User::factory()->create([
            'name' => 'Employee',
            'email' => 'employee@example.com',
            'department_id' => $department->id,
        ]);
        $employee->assignRole('employee');
    }
}
