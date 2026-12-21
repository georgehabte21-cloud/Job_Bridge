<?php

namespace App\Services;

use App\Models\CompanyMember;
use App\Models\JobCategory;
use App\Models\JobListing;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class JobListingService
{
    public function getPublicJobs(array $filters = []): LengthAwarePaginator
    {
        return JobListing::query()
            ->with(['company', 'category'])
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('closes_at')
                    ->orWhere('closes_at', '>', now());
            })
            ->whereHas('company', function ($query) {
                $query->where('approval_status', 'approved');
            })
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'ilike', "%{$search}%")
                        ->orWhereHas('company', function ($companyQuery) use ($search) {
                            $companyQuery->where('name', 'ilike', "%{$search}%");
                        });
                });
            })
            ->when($filters['category_id'] ?? null, function ($query, $categoryId) {
                $query->where('job_category_id', $categoryId);
            })
            ->when($filters['location'] ?? null, function ($query, $location) {
                $query->where('location', 'ilike', "%{$location}%");
            })
            ->when($filters['employment_type'] ?? null, function ($query, $type) {
                $query->where('employment_type', $type);
            })
            ->when($filters['workplace_type'] ?? null, function ($query, $type) {
                $query->where('workplace_type', $type);
            })
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhereDate('starts_at', '<=', today());
            })
            ->when($filters['salary_min'] ?? null, function ($query, $salary) {
                $query->where(function ($query) use ($salary) {
                    $query->whereNull('salary_max')
                        ->orWhere('salary_max', '>=', $salary);
                });
            })
            ->when($filters['salary_max'] ?? null, function ($query, $salary) {
                $query->where(function ($query) use ($salary) {
                    $query->whereNull('salary_min')
                        ->orWhere('salary_min', '<=', $salary);
                });
            })
            ->orderByDesc('published_at')
            ->paginate(15)
            ->withQueryString();
    }

    public function getManagedJobs(User $user): LengthAwarePaginator
    {
        return JobListing::query()
            ->with(['company', 'category'])
            ->whereHas('company.members', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('status', 'active');
            })
            ->latest()
            ->paginate(15);
    }

    public function create(User $user, array $data): JobListing
    {
        $this->ensureCompanyMembership($user, $data['company_id']);

        $data['created_by'] = $user->id;
        $data['slug'] = $this->generateSlug($data['title']);
        $data['status'] = 'draft';
        $data['published_at'] = null;
        $data['salary_currency'] = $data['salary_currency'] ?? 'ETB';
        $data = $this->prepareJobDates($data);

        return JobListing::create($data);
    }

    public function update(
        User $user,
        JobListing $job,
        array $data
    ): JobListing {
        $this->ensureCompanyMembership($user, $job->company_id);

        if ($job->status === 'closed') {
            throw ValidationException::withMessages([
                'job' => 'Closed jobs cannot be edited.',
            ]);
        }

        if (isset($data['job_category_id'])) {
            $category = JobCategory::find(
                $data['job_category_id']
            );

            if (! $category || ! $category->is_active) {
                throw ValidationException::withMessages([
                    'job_category_id' => 'Select an active job category.',
                ]);
            }
        }

        if (isset($data['title']) && $data['title'] !== $job->title) {
            $data['slug'] = $this->generateSlug(
                $data['title'],
                $job->id
            );
        }
        $data = $this->prepareJobDates($data);
        $job->update($data);

        return $job->refresh()->load(['company', 'category']);
    }

    public function publish(User $user, JobListing $job): JobListing
    {
        $this->ensureCompanyMembership($user, $job->company_id);

        $job->load(['company', 'category']);

        if ($job->status === 'closed') {
            throw ValidationException::withMessages([
                'job' => 'A closed job cannot be published again.',
            ]);
        }

        if ($job->company->approval_status !== 'approved') {
            throw ValidationException::withMessages([
                'company' => 'Your company must be approved before publishing jobs.',
            ]);
        }

        if (! $job->category || ! $job->category->is_active) {
            throw ValidationException::withMessages([
                'job_category_id' => 'Activate the job category before publishing.',
            ]);
        }

        $job->update([
            'status' => 'published',
            'published_at' => $job->published_at ?? now(),
        ]);

        return $job->refresh()->load(['company', 'category']);
    }

    public function close(User $user, JobListing $job): JobListing
    {
        $this->ensureCompanyMembership($user, $job->company_id);

        if ($job->status === 'closed') {
            throw ValidationException::withMessages([
                'job' => 'This job is already closed.',
            ]);
        }

        $job->update([
            'status' => 'closed',
        ]);

        return $job->refresh()->load(['company', 'category']);
    }

    private function ensureCompanyMembership(
        User $user,
        int $companyId
    ): void {
        $isMember = CompanyMember::query()
            ->where('company_id', $companyId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();

        if (! $isMember) {
            abort(403, 'You are not authorized to manage jobs for this company.');
        }
    }

    private function generateSlug(
        string $title,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($title);

        if ($baseSlug === '') {
            $baseSlug = 'job';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            JobListing::query()
                ->where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter++;
        }

        return $slug;
    }

    private function prepareJobDates(array $data): array
    {
        if (isset($data['starts_at'])) {
            $data['starts_at'] = Carbon::parse($data['starts_at'])
                ->toDateString();
        }

        if (isset($data['closes_at'])) {
            $data['closes_at'] = Carbon::parse($data['closes_at'])
                ->endOfDay();
        }

        return $data;
    }
}
