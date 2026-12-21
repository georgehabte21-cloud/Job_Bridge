<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated());
        $result['user']->loadMissing('roles.permissions');

        return response()->json([
            'message' => app()->getLocale() === 'am'
                ? 'መለያዎ በተሳካ ሁኔታ ተፈጥሯል።'
                : 'Account registered successfully.',
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
            'token_type' => 'Bearer',
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated());
        $result['user']->loadMissing('roles.permissions','company');

        return response()->json([
            'message' => app()->getLocale() === 'am'
                ? 'በተሳካ ሁኔታ ገብተዋል።'
                : 'Login successful.',
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return response()->json([
            'message' => app()->getLocale() === 'am'
                ? 'በተሳካ ሁኔታ ወጥተዋል።'
                : 'Logout successful.',
        ]);
    }

    public function user(Request $request): UserResource
    {
        $user = $request->user()->loadMissing('roles.permissions','company');

        return new UserResource($user);
    }
}
