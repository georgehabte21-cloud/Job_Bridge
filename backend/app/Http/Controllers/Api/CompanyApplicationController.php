<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CompanyApplicationController extends Controller
{
    public function status(Request $request): JsonResponse
    {
        $company = $request->user()
            ->managedCompanies()
            ->wherePivot('status', 'active')
            ->latest('companies.created_at')
            ->first();

        if (!$company) {
            return response()->json([
                'message' => 'No company application was found for your account.',
            ], 404);
        }

        return response()->json([
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
                'approval_status' => $company->approval_status,
                'rejection_reason' => $company->rejection_reason,
                'reviewed_at' => $company->reviewed_at,
            ],
        ]);
    }
}
