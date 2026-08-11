<?php

namespace App\Policies;

use App\Models\AutomationRule;
use App\Models\User;

class AutomationRulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('automation.view');
    }

    public function toggle(User $user, AutomationRule $automationRule): bool
    {
        return $user->hasPermissionTo('automation.manage');
    }
}
