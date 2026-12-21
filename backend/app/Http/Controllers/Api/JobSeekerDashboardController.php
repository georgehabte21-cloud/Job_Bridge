<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\JobSeekerDashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobSeekerDashboardController extends Controller
{
    public function __construct(
        private JobSeekerDashboardService $dashboardService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $this->dashboardService->getDashboard($user);

        return response()->json([
            'message' => 'Job seeker dashboard retrieved successfully.',
            'data' => $data,
        ]);
    }
}
