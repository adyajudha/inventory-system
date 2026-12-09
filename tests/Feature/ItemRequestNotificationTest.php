<?php

use App\Models\ItemRequest;
use App\Models\User;
use App\Notifications\NewItemRequestSubmitted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['features.notifications' => true]);
});

it('notifies users who can approve item requests, and no one else, when a request is submitted', function () {
    Permission::firstOrCreate(['name' => 'Approve:ItemRequest', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'admin'])->givePermissionTo('Approve:ItemRequest');
    Role::firstOrCreate(['name' => 'employee']);

    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $requester = User::factory()->create();
    $requester->assignRole('employee');

    $otherEmployee = User::factory()->create();
    $otherEmployee->assignRole('employee');

    Notification::fake();

    ItemRequest::factory()->create(['user_id' => $requester->id]);

    Notification::assertSentTo($admin, NewItemRequestSubmitted::class);
    Notification::assertNotSentTo($requester, NewItemRequestSubmitted::class);
    Notification::assertNotSentTo($otherEmployee, NewItemRequestSubmitted::class);
});
