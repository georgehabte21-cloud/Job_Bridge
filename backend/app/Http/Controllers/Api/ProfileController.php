<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateJobSeekerProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\UpdateRecruiterProfileRequest;
use App\Http\Requests\UploadJobSeekerCvRequest;
use App\Services\ProfileService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function __construct(
        private ProfileService $profileService
    ) {}

    /**
     * Get the authenticated user's complete profile.
     */
    public function show(Request $request): JsonResponse
    {
        $user = $this->profileService->getProfile(
            $request->user()
        );

        return response()->json([
            'message' => 'Profile retrieved successfully.',
            'data' => $user,
        ]);
    }

    /**
     * Update shared account information.
     */
    public function update(
        UpdateProfileRequest $request
    ): JsonResponse {
        $user = $this->profileService->updateProfile(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'message' => 'Profile updated successfully.',
            'data' => $user,
        ]);
    }

    /**
     * Update Job Seeker professional information.
     */
    public function updateJobSeeker(
        UpdateJobSeekerProfileRequest $request
    ): JsonResponse {
        $this->ensureRole($request, 'job-seeker');

        $profile = $this->profileService->updateJobSeekerProfile(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'message' => 'Job Seeker profile updated successfully.',
            'data' => $profile,
        ]);
    }

    /**
     * Update Recruiter professional information.
     */
    public function updateRecruiter(
        UpdateRecruiterProfileRequest $request
    ): JsonResponse {
        $this->ensureRole($request, 'recruiter');

        $profile = $this->profileService->updateRecruiterProfile(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'message' => 'Recruiter profile updated successfully.',
            'data' => $profile,
        ]);
    }

    private function ensureRole(
        Request $request,
        string $role
    ): void {
        $user = $request->user();

        if (! $user->roles()->where('slug', $role)->exists()) {
            throw new AuthorizationException(
                'You are not authorized to access this profile.'
            );
        }
    }

    /**
     * Upload or replace the Job Seeker CV.
     */
    public function uploadCv(
        UploadJobSeekerCvRequest $request
    ): JsonResponse {
        $profile = $this->profileService->uploadJobSeekerCv(
            $request->user(),
            $request->file('cv')
        );

        return response()->json([
            'message' => 'CV uploaded successfully.',
            'data' => [
                'cv_original_name' => $profile->cv_original_name,
                'has_cv' => true,
            ],
        ]);
    }

    /**
     * Download the authenticated Job Seeker's CV.
     */
    public function downloadCv(Request $request)
    {
        $this->ensureRole($request, 'job-seeker');

        $user = $request->user();

        $profile = $user->jobSeekerProfile;

        abort_unless(
            $profile && $profile->cv_path,
            404,
            'CV not found.'
        );

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($profile->cv_path),
            404,
            'CV file does not exist.'
        );

        return $disk->download(
            $profile->cv_path,
            $profile->cv_original_name ?: 'cv.pdf',
            [
                'Content-Type' => 'application/pdf',
            ]
        );
    }

    /**
     * Delete the authenticated Job Seeker's CV.
     */
    public function deleteCv(Request $request): JsonResponse
    {
        $this->ensureRole($request, 'job-seeker');

        $this->profileService->deleteJobSeekerCv(
            $request->user()
        );

        return response()->json([
            'message' => 'CV deleted successfully.',
        ]);
    }
}
