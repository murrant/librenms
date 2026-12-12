<?php

namespace App\Policies;

use App\Facades\Permissions;
use App\Models\Snmptrap;
use App\Models\User;

class SnmptrapPolicy
{
    use ChecksGlobalPermissions;

    public function viewAny(User $user): bool
    {
        return $this->hasGlobalPermission($user, 'view', true)
            || $this->hasGlobalPermission($user, 'viewAll');
    }

    public function viewAll(User $user): bool
    {
        return $this->hasGlobalPermission($user, 'viewAll');
    }

    /**
     * Without a model, whether the user can view the ones they can reach (used by list scopes).
     * Traps from unknown sources have no device, so only viewAll sees them.
     */
    public function view(User $user, ?Snmptrap $snmptrap = null): bool
    {
        if ($this->hasGlobalPermission($user, 'viewAll')) {
            return true;
        }

        return $this->hasGlobalPermission($user, 'view', true)
            && (! $snmptrap instanceof Snmptrap || ($snmptrap->device_id !== null && Permissions::canAccessDevice($snmptrap->device_id, $user)));
    }
}
