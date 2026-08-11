<?php

namespace App\Policies;

use App\Models\User;

class SoftwareInventoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('software.view') || $user->hasPermissionTo('software.manage');
    }

    public function manage(User $user): bool
    {
        return $user->hasPermissionTo('software.manage');
    }
}
