<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJobApplicationRequest;
use App\Http\Requests\UpdateJobApplicationStatusRequest;
use App\Http\Resources\JobApplicationResource;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Services\JobApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class JobApplicationController extends Controller
{
    public function __construct(
        private JobApplicationService $applicationService
    ) {}

    /**
     * Submit an application.
     */
    public function store(
        StoreJobApplicationRequest $request
    ): JsonResponse {
        $application = $this->applicationService->submit(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'message' => 'Your application was submitted successfully.',
            'data' => new JobApplicationResource($application),
        ], 201);
    }

    public function index(): AnonymousResourceCollection
    {
        $applications = $this->applicationService->myApplications(
            request()->user()
        );

        return JobApplicationResource::collection($applications);
    }

    public function applicants(
        JobListing $job_listing
    ): AnonymousResourceCollection {
        $applications = $this->applicationService->applicantsForJob(
            request()->user(),
            $job_listing
        );

        return JobApplicationResource::collection($applications);
    }

    public function updateStatus(
        UpdateJobApplicationStatusRequest $request,
        JobApplication $job_application
    ): JobApplicationResource {
        $application = $this->applicationService->updateApplicationStatus(
            $request->user(),
            $job_application,
            $request->validated('status')
        );

        return new JobApplicationResource($application);
    }

    public function downloadCv(
        JobApplication $job_application
    ) {
        return $this->applicationService->downloadApplicationCv(
            request()->user(),
            $job_application
        );
    }
}
