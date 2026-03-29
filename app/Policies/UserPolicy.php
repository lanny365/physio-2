<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $authUser)
    {
        return $authUser->isSuperAdmin() || $authUser->isAdmin() || $authUser->isSuperUser();
    }

    public function view(User $authUser, User $user)
    {
        return $authUser->isSuperAdmin()
            || $authUser->isAdmin()
            || ($authUser->isSuperUser() && $authUser->branch_id === $user->branch_id)
            || $authUser->id === $user->id;
    }

    public function create(User $authUser)
    {
        return $authUser->isSuperAdmin() || $authUser->isAdmin() || $authUser->isSuperUser();
    }

    public function update(User $authUser, User $user)
    {
        return $authUser->isSuperAdmin()
            || ($authUser->isAdmin() && !$user->isSuperAdmin())
            || ($authUser->isSuperUser() && $authUser->branch_id === $user->branch_id && !$user->isSuperAdmin());
    }

    public function delete(User $authUser, User $user)
    {
        return $authUser->isSuperAdmin()
            || ($authUser->isAdmin() && !$user->isSuperAdmin())
            || ($authUser->isSuperUser() && $authUser->branch_id === $user->branch_id && !$user->isSuperAdmin());
    }

    public function deactivate(User $authUser, User $user)
    {
        return $authUser->isSuperAdmin()
            || ($authUser->isAdmin() && !$user->isSuperAdmin())
            || ($authUser->isSuperUser() && $authUser->branch_id === $user->branch_id && !$user->isSuperAdmin());
    }

    public function activate(User $authUser, User $user)
    {
        return $authUser->isSuperAdmin()
            || ($authUser->isAdmin() && !$user->isSuperAdmin())
            || ($authUser->isSuperUser() && $authUser->branch_id === $user->branch_id && !$user->isSuperAdmin());
    }

    public function viewAuditTrail(User $authUser, User $user)
    {
        return $authUser->isSuperAdmin()
            || $authUser->isAdmin()
            || ($authUser->isSuperUser() && $authUser->branch_id === $user->branch_id);
    }

    public function viewAllAuditTrails(User $authUser)
    {
        return $authUser->isSuperAdmin() || $authUser->isAdmin();
    }
}
