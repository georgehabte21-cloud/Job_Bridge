<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\PermissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserRoleController extends Controller
{
    private const ADMIN_ROLE = 'system-admin';
    private const ADMIN_PERMISSION = 'system-admin.manage';

    public function __construct(
        private PermissionService $permissionService
    ) {}

    public function index(User $user): JsonResponse
    {
        $this->authorizeAdminTarget($user);

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'roles' => $user->roles()
                ->with('permissions')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request, User $user): JsonResponse
    {
        $actor = $request->user();

        if ($actor->is($user)) {
            return response()->json([
                'message' => 'You cannot assign roles to your own account.',
            ], 403);
        }

        $data = $request->validate([
            'role_ids' => ['required', 'array', 'min:1'],
            'role_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('roles', 'id'),
            ],
        ]);

        $roles = Role::whereIn('id', $data['role_ids'])->get();

        $targetHasAdminRole = $user->roles()
            ->where('slug', self::ADMIN_ROLE)
            ->exists();

        $requestsAdminRole = $roles->contains(
            fn (Role $role) => $role->slug === self::ADMIN_ROLE
        );

        if (
            ($targetHasAdminRole || $requestsAdminRole) &&
            !$this->hasAdminManagementPermission($actor)
        ) {
            return response()->json([
                'message' => 'You are not authorized to manage System Administrator access.',
            ], 403);
        }

        DB::transaction(function () use ($user, $roles): void {
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedUser->roles()->syncWithoutDetaching(
                $roles->modelKeys()
            );
        });

        return response()->json([
            'message' => 'Roles assigned successfully.',
            'data' => $user->fresh()->roles()->with('permissions')->get(),
        ]);
    }

    public function destroy(
        Request $request,
        User $user,
        Role $role
    ): JsonResponse {
        $actor = $request->user();

        if ($actor->is($user)) {
            return response()->json([
                'message' => 'You cannot remove roles from your own account.',
            ], 403);
        }

        $this->authorizeAdminTarget($user);

        $isAssigned = $user->roles()
            ->whereKey($role->id)
            ->exists();

        if (!$isAssigned) {
            return response()->json([
                'message' => 'This role is not assigned to the user.',
            ], 404);
        }

        if (
            $role->slug === self::ADMIN_ROLE &&
            !$this->hasAdminManagementPermission($actor)
        ) {
            return response()->json([
                'message' => 'You are not authorized to remove System Administrator access.',
            ], 403);
        }

        DB::transaction(function () use ($user, $role): void {
            $lockedRole = Role::whereKey($role->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedRole->slug === self::ADMIN_ROLE &&
                $lockedUser->status === 'active'
            ) {
                $activeAdminCount = User::where('status', 'active')
                    ->whereHas('roles', function ($query): void {
                        $query->where('roles.slug', self::ADMIN_ROLE);
                    })
                    ->count();

                if ($activeAdminCount <= 1) {
                    abort(response()->json([
                        'message' => 'Cannot remove the last active System Administrator.',
                    ], 409));
                }
            }

            $lockedUser->roles()->detach($lockedRole->id);
        });

        return response()->json([
            'message' => 'Role removed successfully.',
        ]);
    }

    private function authorizeAdminTarget(User $user): void
    {
        $targetHasAdminRole = $user->roles()
            ->where('slug', self::ADMIN_ROLE)
            ->exists();

        if (
            $targetHasAdminRole &&
            !$this->hasAdminManagementPermission(request()->user())
        ) {
            abort(response()->json([
                'message' => 'You are not authorized to manage System Administrator access.',
            ], 403));
        }
    }

    private function hasAdminManagementPermission(User $user): bool
    {
        return $this->permissionService->userHasPermission(
            $user,
            self::ADMIN_PERMISSION
        );
    }
}
