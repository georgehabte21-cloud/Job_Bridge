<?php

namespace App\Services;

use App\Jobs\SendNotificationEmail;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use App\Notifications\ApplicationReceivedNotification;
use App\Notifications\ApplicationStatusChangedNotification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Throwable;

class JobApplicationService
{
    public function __construct(
        private CvStorageService $cvStorage
    ) {}

    /**
     * Submit a job application.
     */
    public function submit(User $user, array $data): JobApplication
    {
        // Only users with the Job Seeker role may apply.
        $isJobSeeker = $user->roles()
            ->where('slug', 'job-seeker')
            ->exists();

        if (! $isJobSeeker) {
            throw ValidationException::withMessages([
                'application' => 'Only job seekers can apply for jobs.',
            ]);
        }

        $storedCvPath = null;

        try {
            [$application, $recruiter, $notification] = DB::transaction(
                function () use ($user, $data, &$storedCvPath) {
                    $job = JobListing::query()
                        ->with(['company.user', 'creator'])
                        ->lockForUpdate()
                        ->findOrFail($data['job_listing_id']);

                    if (
                        $job->status !== 'published' ||
                        $job->company?->approval_status !== 'approved'
                    ) {
                        throw ValidationException::withMessages([
                            'job_listing_id' => 'This job is not available for applications.',
                        ]);
                    }

                    if (
                        $job->starts_at !== null &&
                        $job->starts_at->startOfDay()->isFuture()
                    ) {
                        throw ValidationException::withMessages([
                            'job_listing_id' => 'Applications for this job have not opened yet.',
                        ]);
                    }

                    if (
                        $job->closes_at !== null &&
                        $job->closes_at->isPast()
                    ) {
                        throw ValidationException::withMessages([
                            'job_listing_id' => 'The application deadline has passed.',
                        ]);
                    }

                    $alreadyApplied = JobApplication::query()
                        ->where('job_listing_id', $job->id)
                        ->where('user_id', $user->id)
                        ->exists();

                    if ($alreadyApplied) {
                        throw ValidationException::withMessages([
                            'application' => 'You have already applied for this job.',
                        ]);
                    }

                    $cv = $this->cvStorage->store(
                        $data['cv'],
                        $user->id
                    );

                    $storedCvPath = $cv['cv_path'];

                    $application = JobApplication::create([
                        'job_listing_id' => $job->id,
                        'user_id' => $user->id,
                        'cv_path' => $cv['cv_path'],
                        'cv_original_name' => $cv['cv_original_name'],
                        'cover_letter' => $data['cover_letter'] ?? null,
                        'status' => 'pending',
                        'applied_at' => now(),
                    ]);

                    // Notify the user who created the job.
                    // If unavailable, notify the company owner.
                    $recruiter = $job->creator ?? $job->company?->user;

                    $notification = null;

                    if ($recruiter) {
                        $notification = new ApplicationReceivedNotification(
                            applicationId: $application->id,
                            jobId: $job->id,
                            jobTitle: $job->title,
                            applicantName: $user->name
                        );

                        // Save the in-app notification in this transaction.
                        Notification::sendNow(
                            $recruiter,
                            $notification,
                            ['database']
                        );
                    }

                    return [
                        $application,
                        $recruiter,
                        $notification,
                    ];
                }
            );
        } catch (Throwable $exception) {
            // Remove the uploaded CV if the transaction fails.
            if ($storedCvPath !== null) {
                $this->cvStorage->delete($storedCvPath);
            }

            throw $exception;
        }

        // Queue the email after the application transaction commits.
        if ($recruiter && $notification) {
            SendNotificationEmail::dispatch(
                $recruiter,
                $notification
            );
        }

        return $application;
    }

    /**
     * Get applications submitted by the current job seeker.
     */
    public function myApplications(User $user): LengthAwarePaginator
    {
        $isJobSeeker = $user->roles()
            ->where('slug', 'job-seeker')
            ->exists();

        if (! $isJobSeeker) {
            throw ValidationException::withMessages([
                'application' => 'Only job seekers can view their applications.',
            ]);
        }

        return JobApplication::query()
            ->where('user_id', $user->id)
            ->with([
                'jobListing.company',
                'jobListing.category',
            ])
            ->latest('applied_at')
            ->paginate(15);
    }

    /**
     * Get applicants for a job.
     */
    public function applicantsForJob(
        User $user,
        JobListing $job
    ): LengthAwarePaginator {
        $hasActiveMembership = $job->company()
            ->whereHas('members', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('status', 'active');
            })
            ->exists();

        if (! $hasActiveMembership) {
            abort(403, 'You are not authorized to view applicants for this job.');
        }

        return JobApplication::query()
            ->where('job_listing_id', $job->id)
            ->with([
                'applicant:id,name,email',
                'jobListing.company',
            ])
            ->latest('applied_at')
            ->paginate(15);
    }

    /**
     * Update an application status and notify the job seeker.
     */
    public function updateApplicationStatus(
        User $user,
        JobApplication $application,
        string $status
    ): JobApplication {
        [$updatedApplication, $applicant, $notification] = DB::transaction(
            function () use ($user, $application, $status) {
                $application = JobApplication::query()
                    ->with([
                        'jobListing.company',
                        'applicant',
                    ])
                    ->lockForUpdate()
                    ->findOrFail($application->id);

                $job = $application->jobListing;

                $hasActiveMembership = $job->company()
                    ->whereHas('members', function ($query) use ($user) {
                        $query->where('user_id', $user->id)
                            ->where('status', 'active');
                    })
                    ->exists();

                if (! $hasActiveMembership) {
                    abort(403, 'You are not authorized to manage this application.');
                }

                $oldStatus = $application->status;

                $application->update([
                    'status' => $status,
                ]);

                $updatedApplication = $application->fresh([
                    'applicant:id,name,email',
                    'jobListing.company',
                    'jobListing.category',
                ]);

                $applicant = $updatedApplication->applicant;
                $notification = null;

                // Do not send a notification if the status did not change.
                if ($oldStatus !== $status && $applicant) {
                    $notification = new ApplicationStatusChangedNotification(
                        applicationId: $updatedApplication->id,
                        jobId: $job->id,
                        jobTitle: $job->title,
                        oldStatus: $oldStatus,
                        newStatus: $status
                    );

                    // Save the in-app notification in this transaction.
                    Notification::sendNow(
                        $applicant,
                        $notification,
                        ['database']
                    );
                }

                return [
                    $updatedApplication,
                    $applicant,
                    $notification,
                ];
            }
        );

        // Queue the email after the transaction commits.
        if ($applicant && $notification) {
            SendNotificationEmail::dispatch(
                $applicant,
                $notification
            );
        }

        return $updatedApplication;
    }

    /**
     * Download an application CV.
     */
    public function downloadApplicationCv(
        User $user,
        JobApplication $application
    ) {
        $application->loadMissing('jobListing');

        $job = $application->jobListing;

        $hasActiveMembership = $job->company()
            ->whereHas('members', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('status', 'active');
            })
            ->exists();

        if (! $hasActiveMembership) {
            abort(403, 'You are not authorized to download this CV.');
        }

        return $this->cvStorage->download(
            $application->cv_path,
            $application->cv_original_name
        );
    }
}
