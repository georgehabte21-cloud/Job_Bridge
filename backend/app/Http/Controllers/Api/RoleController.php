<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index(): JsonResponse
    {
        $roles = Role::query()
            ->withCount(['users', 'permissions'])
            ->orderBy('name')
            ->paginate(15);

        return response()->json($roles);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                'unique:roles,slug',
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $role = Role::create($data);

        return response()->json([
            'message' => 'Role created successfully.',
            'data' => $role,
        ], 201);
    }

    public function show(Role $role): JsonResponse
    {
        $role->load('permissions')
            ->loadCount(['users', 'permissions']);

        return response()->json([
            'data' => $role,
        ]);
    }

    public function update(Request $request, Role $role): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('roles', 'slug')->ignore($role->id),
            ],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ]);

        if (
            $role->slug === 'system-admin' &&
            isset($data['slug']) &&
            $data['slug'] !== 'system-admin'
        ) {
            return response()->json([
                'message' => 'The System Administrator role slug cannot be changed.',
            ], 422);
        }

        $role->update($data);

        return response()->json([
            'message' => 'Role updated successfully.',
            'data' => $role->fresh(),
        ]);
    }

    public function destroy(Role $role): JsonResponse
    {
        if ($role->slug === 'system-admin') {
            return response()->json([
                'message' => 'The System Administrator role cannot be deleted.',
            ], 409);
        }

        if ($role->users()->exists()) {
            return response()->json([
                'message' => 'This role is assigned to users and cannot be deleted.',
            ], 409);
        }

        $role->delete();

        return response()->json([
            'message' => 'Role deleted successfully.',
        ]);
    }
}
