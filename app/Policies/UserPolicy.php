<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:User');
    }

    /**
     * Super admins pass every check via Gate::before, so reaching this method
     * means the acting user is not a super admin and must not touch one.
     */
    public function update(AuthUser $authUser, User $user): bool
    {
        return $authUser->can('Update:User') && ! $user->hasRole('super_admin');
    }
}
