<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    
public function register(array $data): array
{
    $user = \Illuminate\Support\Facades\DB::transaction(
        function () use ($data) {
            $role = \App\Models\Role::where(
                'slug',
                'job-seeker'
            )->firstOrFail();

            $user = \App\Models\User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $user->roles()->attach($role->id);

            return $user;
        }
    );

    return [
        'user' => $user,
        'token' => $user->createToken('careerbridge-api')->plainTextToken,
    ];
}


    public function login(array $data): array
    {
        $user = User::where('email', $data['email'])->first();

        if (
            !$user ||
            !Hash::check($data['password'], $user->password) ||
            $user->status !== 'active'
        ) {
            $message = app()->getLocale() === 'am'
                ? 'የኢሜይል አድራሻው ወይም የይለፍ ቃሉ ልክ አይደለም፣ ወይም መለያው ንቁ አይደለም።'
                : 'The credentials are invalid or the account is not active.';

            throw ValidationException::withMessages([
                'email' => [$message],
            ]);
        }

        return [
            'user' => $user,
            'token' => $user->createToken('careerbridge-api')->plainTextToken,
        ];
    }

    public function logout(User $user): void
    {
        $token = $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }
    }
}
