<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    private const PROTECTED_SLUGS = [
        'roles.manage',
        'permissions.manage',
        'system-admin.manage',
    ];

    public function index(): JsonResponse
    {
        $permissions = Permission::query()
            ->withCount('roles')
            ->orderBy('name')
            ->paginate(15);

        return response()->json($permissions);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z0-9._-]+$/',
                'unique:permissions,slug',
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $permission = Permission::create($data);

        return response()->json([
            'message' => 'Permission created successfully.',
            'data' => $permission,
        ], 201);
    }

    public function show(Permission $permission): JsonResponse
    {
        $permission->load('roles')
            ->loadCount('roles');

        return response()->json([
            'data' => $permission,
        ]);
    }

    public function update(
        Request $request,
        Permission $permission
    ): JsonResponse {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('permissions', 'slug')->ignore($permission->id),
            ],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ]);

        if (
            in_array($permission->slug, self::PROTECTED_SLUGS, true) &&
            isset($data['slug']) &&
            $data['slug'] !== $permission->slug
        ) {
            return response()->json([
                'message' => 'This permission slug is protected and cannot be changed.',
            ], 409);
        }

        if (
            isset($data['slug']) &&
            $data['slug'] !== $permission->slug &&
            $permission->roles()->exists()
        ) {
            return response()->json([
                'message' => 'Cannot change the slug of a permission assigned to roles.',
            ], 409);
        }

        $permission->update($data);

        return response()->json([
            'message' => 'Permission updated successfully.',
            'data' => $permission->fresh(),
        ]);
    }

    public function destroy(Permission $permission): JsonResponse
    {
        if (in_array($permission->slug, self::PROTECTED_SLUGS, true)) {
            return response()->json([
                'message' => 'This permission is protected and cannot be deleted.',
            ], 409);
        }

        if ($permission->roles()->exists()) {
            return response()->json([
                'message' => 'This permission is assigned to roles and cannot be deleted.',
            ], 409);
        }

        $permission->delete();

        return response()->json([
            'message' => 'Permission deleted successfully.',
        ]);
    }
}
