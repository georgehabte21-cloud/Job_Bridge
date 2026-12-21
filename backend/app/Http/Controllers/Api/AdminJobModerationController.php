<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\JobListingResource;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminJobModerationController extends Controller
{
    /**
     * Display all jobs for administrator moderation.
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => [
                'nullable',
                Rule::in(['draft', 'published', 'closed']),
            ],
            'search' => ['nullable', 'string', 'max:150'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $jobs = JobListing::query()
            ->with([
                'company:id,name,slug,approval_status',
                'category:id,name,slug',
                'creator:id,name,email',
            ])
            ->when(
                $filters['status'] ?? null,
                fn ($query, $status) => $query->where('status', $status)
            )
            ->when(
                $filters['search'] ?? null,
                function ($query, $search) {
                    $query->where(function ($query) use ($search) {
                        $query->where('title', 'ilike', "%{$search}%")
                            ->orWhere('description', 'ilike', "%{$search}%")
                            ->orWhereHas('company', function ($companyQuery) use ($search) {
                                $companyQuery->where('name', 'ilike', "%{$search}%");
                            });
                    });
                }
            )
            ->latest()
            ->paginate($filters['per_page'] ?? 15)
            ->withQueryString();

        return JobListingResource::collection($jobs);
    }

    /**
     * Close a published job that violates platform rules.
     */
    public function close(JobListing $jobListing)
    {
        $job = DB::transaction(function () use ($jobListing) {
            $job = JobListing::query()
                ->lockForUpdate()
                ->findOrFail($jobListing->id);

            if ($job->status !== 'published') {
                abort(422, 'Only published jobs can be closed by moderation.');
            }

            $job->update([
                'status' => 'closed',
            ]);

            return $job;
        });

        return response()->json([
            'message' => 'Job closed successfully.',
            'data' => new JobListingResource(
                $job->load(['company', 'category', 'creator'])
            ),
        ]);
    }
}
