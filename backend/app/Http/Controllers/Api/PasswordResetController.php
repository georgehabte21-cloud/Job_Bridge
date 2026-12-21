<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendNotificationEmail;
use App\Notifications\PasswordChangedNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'message' => 'If the account exists, password reset instructions have been sent.',
            ]);
        }

        if ($status === Password::RESET_THROTTLED) {
            return response()->json([
                'message' => 'Please wait before requesting another reset link.',
            ], 429);
        }

        // Do not reveal whether an email is registered.
        return response()->json([
            'message' => 'If the account exists, password reset instructions have been sent.',
        ]);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'confirmed',
                PasswordRule::min(8),
            ],
        ]);
        $resetUser = null;
        $status = Password::reset(
            $data,
            function ($user, string $password) use (&$resetUser) {
                DB::transaction(function () use ($user, $password) {
                    $user->forceFill([
                        'password' => $password,
                        'remember_token' => Str::random(60),
                    ])->save();

                    $user->tokens()->delete();

                    Notification::sendNow(
                        $user,
                        new PasswordChangedNotification,
                        ['database']
                    );
                });

                $resetUser = $user;
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [
                    $status === Password::INVALID_TOKEN
                        ? 'The password reset token is invalid or expired.'
                        : 'Unable to reset the password. Please request a new reset link.',
                ],
            ]);
        }
        if ($resetUser) {
            SendNotificationEmail::dispatch(
                $resetUser,
                new PasswordChangedNotification
            );
        }

        return response()->json([
            'message' => 'Password reset successfully. Please log in again.',
        ]);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => [
                'required',
                'confirmed',
                'different:current_password',
                PasswordRule::min(8),
            ],
        ]);

        $user = $request->user();

        if (! Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => [
                    'The current password is incorrect.',
                ],
            ]);
        }

        DB::transaction(function () use ($user, $data) {
            $user->forceFill([
                'password' => $data['password'],
                'remember_token' => Str::random(60),
            ])->save();

            // Keep the current session token.
            $currentToken = $user->currentAccessToken();

            if ($currentToken && method_exists($currentToken, 'getKey')) {
                $user->tokens()
                    ->where('id', '!=', $currentToken->getKey())
                    ->delete();
            }

            Notification::sendNow(
                $user,
                new PasswordChangedNotification,
                ['database']
            );
        });

        // Send email after the database transaction succeeds.
        SendNotificationEmail::dispatch(
            $user,
            new PasswordChangedNotification
        );

        return response()->json([
            'message' => 'Password changed successfully.',
        ]);
    }
}
