<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJobListingRequest;
use App\Http\Requests\UpdateJobListingRequest;
use App\Http\Resources\JobListingResource;
use App\Models\JobListing;
use App\Services\JobListingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class JobListingController extends Controller
{
    public function __construct(
        private readonly JobListingService $jobListingService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'string', 'max:150'],
            'category_id' => ['sometimes', 'integer', 'exists:job_categories,id'],
            'location' => ['sometimes', 'string', 'max:150'],
            'employment_type' => ['sometimes', 'string', 'max:50'],
            'workplace_type' => ['sometimes', 'string', 'max:50'],
            'salary_min' => ['sometimes', 'numeric', 'min:0'],
            'salary_max' => ['sometimes', 'numeric', 'min:0'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);

        return JobListingResource::collection(
            $this->jobListingService->getPublicJobs($filters)
        );
    }

    public function show(JobListing $job_listing): JobListingResource
    {
        abort_unless(
            $job_listing->status === 'published'
                && $job_listing->company->approval_status === 'approved'
                && (
                    ! $job_listing->closes_at
                    || $job_listing->closes_at->isFuture()
                )
                && (
                    ! $job_listing->starts_at
                    || $job_listing->starts_at->toDateString() <= today()->toDateString()
                ),
            404
        );

        return new JobListingResource(
            $job_listing->load(['company', 'category'])
        );
    }

    public function managedIndex(
        Request $request
    ): AnonymousResourceCollection {
        return JobListingResource::collection(
            $this->jobListingService->getManagedJobs($request->user())
        );
    }

    public function store(
        StoreJobListingRequest $request
    ): JsonResponse {
        $job = $this->jobListingService->create(
            $request->user(),
            $request->validated()
        );

        return (new JobListingResource(
            $job->load(['company', 'category'])
        ))->response()->setStatusCode(201);
    }

    public function update(
        UpdateJobListingRequest $request,
        JobListing $job_listing
    ): JobListingResource {
        $job = $this->jobListingService->update(
            $request->user(),
            $job_listing,
            $request->validated()
        );

        return new JobListingResource($job);
    }

    public function publish(
        Request $request,
        JobListing $job_listing
    ): JobListingResource {
        $job = $this->jobListingService->publish(
            $request->user(),
            $job_listing
        );

        return new JobListingResource($job);
    }

    public function close(
        Request $request,
        JobListing $job_listing
    ): JobListingResource {

        $job = $this->jobListingService->close(
            $request->user(),
            $job_listing
        );
        

        return new JobListingResource($job);
    }
}
