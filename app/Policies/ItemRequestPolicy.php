<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ItemRequest;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ItemRequestPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ItemRequest');
    }

    public function view(AuthUser $authUser, ItemRequest $itemRequest): bool
    {
        return $authUser->can('View:ItemRequest')
            && ($authUser->id === $itemRequest->user_id || $authUser->can('Approve:ItemRequest'));
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ItemRequest');
    }

    public function update(AuthUser $authUser, ItemRequest $itemRequest): bool
    {
        return $authUser->can('Update:ItemRequest')
            && ($authUser->id === $itemRequest->user_id || $authUser->can('Approve:ItemRequest'));
    }

    public function delete(AuthUser $authUser, ItemRequest $itemRequest): bool
    {
        return $authUser->can('Delete:ItemRequest');
    }
}
