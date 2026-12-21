<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendNotificationEmail;
use App\Models\User;
use App\Notifications\AccountStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * List users with pagination.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => [
                'nullable',
                Rule::in(['active', 'suspended']),
            ],
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $users = User::query()
            ->with('roles:id,name,slug')
            ->when(
                $validated['status'] ?? null,
                fn ($query, $status) => $query->where('status', $status)
            )
            ->when(
                $validated['search'] ?? null,
                function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'ilike', "%{$search}%")
                            ->orWhere('email', 'ilike', "%{$search}%");
                    });
                }
            )
            ->latest()
            ->paginate($validated['per_page'] ?? 15);

        return response()->json([
            'message' => 'Users retrieved successfully.',
            'data' => $users,
        ]);
    }

    /**
     * Suspend a user account.
     */
    public function suspend(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return response()->json([
                'message' => 'You cannot suspend your own account.',
            ], 422);
        }

        $target = DB::transaction(function () use ($user) {
            $target = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            if ($target->status === 'suspended') {
                return null;
            }

            // Protect the last active System Administrator.
            $isSystemAdmin = $target->roles()
                ->where('slug', 'system-admin')
                ->exists();

            if ($isSystemAdmin) {
                $activeAdmins = User::query()
                    ->where('status', 'active')
                    ->whereHas('roles', function ($query) {
                        $query->where('slug', 'system-admin');
                    })
                    ->count();

                if ($activeAdmins <= 1) {
                    abort(422, 'The last active System Administrator cannot be suspended.');
                }
            }

            $target->update([
                'status' => 'suspended',
            ]);
            // Revoke all existing API tokens.
            $target->tokens()->delete();

            Notification::sendNow(
                $target,
                new AccountStatusNotification('suspended'),
                ['database']
            );

            return $target;
        });

        if (! $target) {
            return response()->json([
                'message' => 'This account is already suspended.',
            ], 422);
        }

        SendNotificationEmail::dispatch(
            $target,
            new AccountStatusNotification('suspended')
        );

        return response()->json([
            'message' => 'User account suspended successfully.',
            'data' => [
                'id' => $target->id,
                'name' => $target->name,
                'email' => $target->email,
                'status' => $target->status,
            ],
        ]);
    }

    /**
     * Reactivate a suspended user account.
     */
    public function reactivate(User $user)
    {
        $target = DB::transaction(function () use ($user) {
            $target = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            if ($target->status === 'active') {
                return null;
            }

            $target->update([
                'status' => 'active',
            ]);

            Notification::sendNow(
                $target,
                new AccountStatusNotification('active'),
                ['database']
            );

            return $target;
        });

        if (! $target) {
            return response()->json([
                'message' => 'This account is already active.',
            ], 422);
        }

        SendNotificationEmail::dispatch(
            $target,
            new AccountStatusNotification('active')
        );

        return response()->json([
            'message' => 'User account reactivated successfully.',
            'data' => [
                'id' => $target->id,
                'name' => $target->name,
                'email' => $target->email,
                'status' => $target->status,
            ],
        ]);
    }
}
