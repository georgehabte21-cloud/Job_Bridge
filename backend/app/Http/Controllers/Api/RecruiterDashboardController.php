<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RecruiterDashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecruiterDashboardController extends Controller
{
    public function __construct(
        private readonly RecruiterDashboardService $dashboardService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'days' => ['sometimes', 'integer', 'in:7,30'],
        ]);

        return response()->json([
            'message' => 'Recruiter dashboard data retrieved successfully.',
            'data' => $this->dashboardService->getDashboardData(
                $request->user(),
                (int) ($validated['days'] ?? 7)
            ),
        ]);
    }
}
