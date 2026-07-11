<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Department::factory()->createMany([
            ['name' => 'Warehouse', 'code' => 'DEPT-WH'],
            ['name' => 'Operations', 'code' => 'DEPT-OPS'],
            ['name' => 'Finance', 'code' => 'DEPT-FIN'],
        ]);

        $this->call(RoleAndPermissionSeeder::class);
        $this->call(ContentBlockSeeder::class);

        if (app()->environment('local')) {
            $this->call(UserSeeder::class);
            $this->call(ItemSeeder::class);
            $this->call(ItemRequestSeeder::class);
        }
    }
}
