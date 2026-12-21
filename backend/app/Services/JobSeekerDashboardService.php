<?php

namespace App\Services;

use App\Models\JobApplication;
use App\Models\User;

class JobSeekerDashboardService
{
    public function getDashboard(User $user): array
    {
        // Only retrieve applications belonging to this logged-in user.
        $applications = JobApplication::query()
            ->where('user_id', $user->id);

        $recentApplications = (clone $applications)
            ->with([
                'jobListing.company',
                'jobListing.category',
            ])
            ->latest('applied_at')
            ->limit(5)
            ->get();

        return [
            'statistics' => [
                'total_applications' => (clone $applications)->count(),

                'pending_applications' => (clone $applications)
                    ->where('status', 'pending')
                    ->count(),

                'reviewing_applications' => (clone $applications)
                    ->where('status', 'reviewing')
                    ->count(),

                'shortlisted_applications' => (clone $applications)
                    ->where('status', 'shortlisted')
                    ->count(),

                'rejected_applications' => (clone $applications)
                    ->where('status', 'rejected')
                    ->count(),
            ],

            'recent_applications' => $recentApplications->map(function ($application) {
                $job = $application->jobListing;

                return [
                    'id' => $application->id,
                    'status' => $application->status,
                    'applied_at' => $application->applied_at?->toDateTimeString(),

                    'job' => $job ? [
                        'id' => $job->id,
                        'title' => $job->title,
                        'slug' => $job->slug,
                        'location' => $job->location,
                        'employment_type' => $job->employment_type,
                        'workplace_type' => $job->workplace_type,
                        'company' => $job->company ? [
                            'name' => $job->company->name,
                            'slug' => $job->company->slug,
                        ] : null,
                        'category' => $job->category?->name,
                    ] : null,
                ];
            })->values(),
        ];
    }
}