<?php

namespace App\Services;

use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RecruiterDashboardService
{
    /**
     * Return dashboard data for companies the recruiter actively manages.
     */
    public function getDashboardData(User $user, int $days = 7): array
    {
        $days = in_array($days, [7, 30], true) ? $days : 7;

        $jobsQuery = JobListing::query()
            ->whereHas('company.members', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('status', 'active');
            });

        $jobIdsQuery = (clone $jobsQuery)->select('id');

        $applicationsQuery = JobApplication::query()
            ->whereIn('job_listing_id', $jobIdsQuery);

        $jobCounts = (clone $jobsQuery)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $applicationCounts = (clone $applicationsQuery)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalApplications = (clone $applicationsQuery)->count();

        $startDate = now()->subDays($days - 1)->startOfDay();

        $dailyApplications = (clone $applicationsQuery)
            ->where('applied_at', '>=', $startDate)
            ->selectRaw('DATE(applied_at) as application_date, COUNT(*) as total')
            ->groupBy('application_date')
            ->orderBy('application_date')
            ->pluck('total', 'application_date');

        $chartData = collect(range(0, $days - 1))
            ->map(function ($offset) use ($startDate, $dailyApplications) {
                $date = $startDate->copy()->addDays($offset);

                return [
                    'date' => $date->toDateString(),
                    'label' => $date->format('M d'),
                    'applications' => (int) ($dailyApplications[$date->toDateString()] ?? 0),
                ];
            })
            ->values();

        $recentApplications = (clone $applicationsQuery)
            ->with([
                'applicant:id,name,email',
                'jobListing:id,title,company_id,location,employment_type',
                'jobListing.company:id,name',
            ])
            ->latest('applied_at')
            ->limit(5)
            ->get();

        $recentJobs = (clone $jobsQuery)
            ->with(['company:id,name', 'category:id,name'])
            ->withCount('applications')
            ->latest()
            ->limit(5)
            ->get();

        $companyNames = (clone $jobsQuery)
            ->join('companies', 'job_listings.company_id', '=', 'companies.id')
            ->distinct()
            ->pluck('companies.name')
            ->values();

        return [
            'recruiter' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],

            'companies' => $companyNames,

            'statistics' => [
                'total_jobs' => (int) $jobCounts->sum(),
                'published_jobs' => (int) ($jobCounts['published'] ?? 0),
                'draft_jobs' => (int) ($jobCounts['draft'] ?? 0),
                'closed_jobs' => (int) ($jobCounts['closed'] ?? 0),

                'total_applications' => $totalApplications,
                'pending_applications' => (int) ($applicationCounts['pending'] ?? 0),
                'reviewing_applications' => (int) ($applicationCounts['reviewing'] ?? 0),
                'shortlisted_applications' => (int) ($applicationCounts['shortlisted'] ?? 0),
                'rejected_applications' => (int) ($applicationCounts['rejected'] ?? 0),
            ],

            'application_activity' => [
                'period_days' => $days,
                'data' => $chartData,
            ],

            'hiring_funnel' => [
                [
                    'status' => 'pending',
                    'label' => 'Pending',
                    'total' => (int) ($applicationCounts['pending'] ?? 0),
                ],
                [
                    'status' => 'reviewing',
                    'label' => 'Under Review',
                    'total' => (int) ($applicationCounts['reviewing'] ?? 0),
                ],
                [
                    'status' => 'shortlisted',
                    'label' => 'Shortlisted',
                    'total' => (int) ($applicationCounts['shortlisted'] ?? 0),
                ],
                [
                    'status' => 'rejected',
                    'label' => 'Rejected',
                    'total' => (int) ($applicationCounts['rejected'] ?? 0),
                ],
            ],

            'recent_applicants' => $recentApplications,
            'recent_jobs' => $recentJobs,
        ];
    }
}
