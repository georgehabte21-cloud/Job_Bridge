<?php

namespace App\Services;
use App\Notifications\EmailChangedNotification;
use App\Jobs\SendEmailChangeAlert;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
class ProfileService
{
    /**
     * Get the authenticated user's complete profile.
     */
    public function getProfile(User $user): User
    {
        return $user->load([
            'roles',
            'jobSeekerProfile',
            'recruiterProfile',
            'company',
        ]);
    }

    /**
     * Update shared account information.
     */
    public function updateProfile(User $user, array $data): User
{
    $oldEmail = $user->email;

    $emailChanged = isset($data['email'])
        && $data['email'] !== $oldEmail;

    DB::transaction(function () use (
        $user,
        $data,
        $emailChanged,
        $oldEmail
    ) {
        $user->update($data);

        if ($emailChanged) {
            $notification = new EmailChangedNotification(
                $oldEmail,
                $user->email
            );

            // Save in-app notification inside the transaction.
            Notification::sendNow(
                $user,
                $notification,
                ['database']
            );
        }
    });

    // Queue the email only after the transaction succeeds.
    if ($emailChanged) {
        SendEmailChangeAlert::dispatch(
            $oldEmail,
            $user->email
        );
    }

    return $this->getProfile($user);
}

    /**
     * Update or create a Job Seeker profile.
     */
    public function updateJobSeekerProfile(
        User $user,
        array $data
    ) {
        return DB::transaction(function () use ($user, $data) {
            return $user->jobSeekerProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $data
            );
        });
    }

    /**
     * Update or create a Recruiter profile.
     */
    public function updateRecruiterProfile(
        User $user,
        array $data
    ) {
        return DB::transaction(function () use ($user, $data) {
            return $user->recruiterProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $data
            );
        });
    }
    /**
 * Upload or replace the Job Seeker CV.
 */
public function uploadJobSeekerCv(
    User $user,
    UploadedFile $file
) {
    return DB::transaction(function () use ($user, $file) {

        $profile = $user->jobSeekerProfile()->firstOrCreate(
            ['user_id' => $user->id]
        );

        // Store the new CV in private storage.
        $newPath = $file->store(
            'job-seeker-cvs/' . $user->id,
            'local'
        );

        // Delete the previous CV after the new upload succeeds.
        if ($profile->cv_path) {
            Storage::disk('local')->delete($profile->cv_path);
        }

        $profile->update([
            'cv_path' => $newPath,
            'cv_original_name' => $file->getClientOriginalName(),
        ]);

        return $profile;
    });
}

/**
 * Delete the Job Seeker CV.
 */
public function deleteJobSeekerCv(User $user): void
{
    DB::transaction(function () use ($user) {

        $profile = $user->jobSeekerProfile;

        if (! $profile || ! $profile->cv_path) {
            return;
        }

        Storage::disk('local')->delete($profile->cv_path);

        $profile->update([
            'cv_path' => null,
            'cv_original_name' => null,
        ]);
    });
}

/**
 * Get the authenticated user's CV path.
 */
public function getJobSeekerCvPath(User $user): ?string
{
    return $user->jobSeekerProfile?->cv_path;
}
}
