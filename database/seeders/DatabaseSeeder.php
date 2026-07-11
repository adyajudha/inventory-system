<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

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

        // Shield's permissions live in the database, not migrations, so they must
        // be regenerated after every migrate:fresh before roles can be assigned
        // any permissions. --ignore-existing-policies protects hand-edited policy
        // files (e.g. ItemRequestPolicy's own-record scoping) from being overwritten.
        Artisan::call('shield:generate', [
            '--panel' => 'admin',
            '--all' => true,
            '--option' => 'policies_and_permissions',
            '--ignore-existing-policies' => true,
            '--no-interaction' => true,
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
