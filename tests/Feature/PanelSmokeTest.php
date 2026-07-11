<?php

use App\Models\Department;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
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
