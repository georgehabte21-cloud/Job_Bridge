<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RolePermissionController extends Controller
{
    public function index(Role $role): JsonResponse
    {
        $permissions = $role->permissions()
            ->orderBy('name')
            ->paginate(15);

        return response()->json([
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'slug' => $role->slug,
            ],
            'permissions' => $permissions,
        ]);
    }

    public function store(Request $request, Role $role): JsonResponse
    {
        $data = $request->validate([
            'permission_ids' => ['present', 'array'],
            'permission_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('permissions', 'id'),
            ],
        ]);

        $permissionIds = array_map(
            'intval',
            $data['permission_ids']
        );

        $result = DB::transaction(function () use (
            $role,
            $permissionIds
        ): bool {
            // Protect essential permissions for System Administrator.
            $protectedPermissions = [
                'roles.manage',
                'permissions.manage',
            ];

            if ($role->slug === 'system-admin') {
                $currentlyAssignedProtectedIds = $role->permissions()
                    ->whereIn('permissions.slug', $protectedPermissions)
                    ->pluck('permissions.id')
                    ->map(fn ($id) => (int) $id)
                    ->all();

                $missingProtectedIds = array_diff(
                    $currentlyAssignedProtectedIds,
                    $permissionIds
                );

                if (! empty($missingProtectedIds)) {
                    return false;
                }
            }

            // Add selected permissions and remove unchecked permissions.
            $role->permissions()->sync($permissionIds);

            return true;
        });

        if (! $result) {
            return response()->json([
                'message' => 'Cannot remove protected management permissions from the System Administrator role.',
            ], 409);
        }

        return response()->json([
            'message' => 'Role permissions updated successfully.',
            'data' => $role->permissions()->orderBy('name')->get(),
        ]);
    }

    public function destroy(
        Role $role,
        Permission $permission
    ): JsonResponse {
        $isAssigned = $role->permissions()
            ->where('permissions.id', $permission->id)
            ->exists();

        if (! $isAssigned) {
            return response()->json([
                'message' => 'This permission is not assigned to the role.',
            ], 404);
        }

        $protectedPermissions = [
            'roles.manage',
            'permissions.manage',
        ];

        if (
            $role->slug === 'system-admin' &&
            in_array($permission->slug, $protectedPermissions, true)
        ) {
            return response()->json([
                'message' => 'Cannot remove a protected management permission from the System Administrator role.',
            ], 409);
        }

        DB::transaction(function () use ($role, $permission): void {
            $role->permissions()->detach($permission->id);
        });

        return response()->json([
            'message' => 'Permission removed from role successfully.',
        ]);
    }
}
