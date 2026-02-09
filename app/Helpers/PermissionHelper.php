<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('isSuperAdm')) {
    function isSuperAdm(): bool
    {
        return Auth::user()->account_role == 'superadmin';
    }
}

if (!function_exists('checkPermit')) {
    /**
     * Check user permissions
     *
     * @param string|array $param Role(s) to check
     * @return bool
     */
    function checkPermit($role): bool
    {
        if (isSuperAdm() || $role == 'superadmin') {
            return true;
        }

        $user = Auth::user();
        $groupRoles = $user->group_role ?? '';
        $userRoles = array_map('trim', explode(',', $groupRoles));

        // Handle both string and array parameters
        if (is_array($role)) {
            return count(array_intersect($role, $userRoles)) > 0;
        }

        return in_array($role, $userRoles);
    }
}

if (!function_exists('canAccess')) {
    /**
     * Check single permission by role_id OR multiple permission by array of role_id
     */
    function canAccess($role): bool
    {
        return checkPermit($role);
    }
}

function dashboardAccess(): bool
{
    $allowedRoles = [7]; //33
    return checkPermit($allowedRoles);
}
