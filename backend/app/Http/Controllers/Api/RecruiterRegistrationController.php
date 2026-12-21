<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecruiterRegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\RecruiterRegistrationService;
use Illuminate\Http\JsonResponse;

class RecruiterRegistrationController extends Controller
{
    public function store(
        RecruiterRegisterRequest $request,
        RecruiterRegistrationService $service
    ): JsonResponse {
        $result = $service->register($request->validated());

        return response()->json([
            'message' => 'Recruiter registration submitted successfully.',
            'user' => new UserResource($result['user']),
            'company' => [
                'id' => $result['company']->id,
                'name' => $result['company']->name,
                'slug' => $result['company']->slug,
                'approval_status' => $result['company']->approval_status,
                'rejection_reason' => $result['company']->rejection_reason,
            ],
            'token' => $result['token'],
            'token_type' => 'Bearer',
        ], 201);
    }
}
