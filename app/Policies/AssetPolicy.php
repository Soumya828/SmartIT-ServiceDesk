<?php

namespace App\Policies;

use App\Models\Asset;
use App\Models\User;

class AssetPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('assets.view') || $user->hasPermissionTo('assets.manage');
    }

    public function view(User $user, Asset $asset): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('assets.manage');
    }

    public function update(User $user, Asset $asset): bool
    {
        return $user->hasPermissionTo('assets.manage');
    }

    public function delete(User $user, Asset $asset): bool
    {
        return $user->hasPermissionTo('assets.manage');
    }

    public function manageWarranty(User $user): bool
    {
        return $user->hasPermissionTo('warranty.manage');
    }
}
