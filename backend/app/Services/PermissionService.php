<?php

namespace App\Services;

use App\Models\User;

class PermissionService
{
    public function userHasPermission(
        User $user,
        string $permissionSlug
    ): bool {
        return $user->roles()
            ->whereHas('permissions', function ($query) use ($permissionSlug) {
                $query->where('permissions.slug', $permissionSlug);
            })
            ->exists();
    }

    public function userHasAnyPermission(
        User $user,
        array $permissionSlugs
    ): bool {
        if ($permissionSlugs === []) {
            return false;
        }

        return $user->roles()
            ->whereHas('permissions', function ($query) use ($permissionSlugs) {
                $query->whereIn('permissions.slug', $permissionSlugs);
            })
            ->exists();
    }

    public function userHasAllPermissions(
        User $user,
        array $permissionSlugs
    ): bool {
        if ($permissionSlugs === []) {
            return false;
        }

        $grantedCount = $user->roles()
            ->whereHas('permissions', function ($query) use ($permissionSlugs) {
                $query->whereIn('permissions.slug', $permissionSlugs);
            })
            ->withCount([
                'permissions as matching_permissions_count' => function ($query) use ($permissionSlugs) {
                    $query->whereIn('permissions.slug', $permissionSlugs);
                },
            ])
            ->get()
            ->sum('matching_permissions_count');

        return $grantedCount >= count(array_unique($permissionSlugs));
    }
}
