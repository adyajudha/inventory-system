<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\UnitOfMeasure;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class UnitOfMeasurePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:UnitOfMeasure');
    }

    public function view(AuthUser $authUser, UnitOfMeasure $unitOfMeasure): bool
    {
        return $authUser->can('View:UnitOfMeasure');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:UnitOfMeasure');
    }

    public function update(AuthUser $authUser, UnitOfMeasure $unitOfMeasure): bool
    {
        return $authUser->can('Update:UnitOfMeasure');
    }

    public function delete(AuthUser $authUser, UnitOfMeasure $unitOfMeasure): bool
    {
        return $authUser->can('Delete:UnitOfMeasure');
    }
}
