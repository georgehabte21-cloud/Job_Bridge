<?php

namespace App\Services;

use App\Models\JobCategory;
use App\Models\JobListing;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class JobCategoryService
{
    public function getActiveCategories(): Collection
    {
        return JobCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function getAllCategories(Request $request): LengthAwarePaginator
    {
        return JobCategory::query()
            ->withCount('jobListings')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->string('search')->toString());

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'ilike', "%{$search}%")
                        ->orWhere('slug', 'ilike', "%{$search}%")
                        ->orWhere('description', 'ilike', "%{$search}%");
                });
            })
            ->when($request->filled('status') && $request->input('status') !== 'all',
                function ($query) use ($request) {
                    $query->where(
                        'is_active',
                        $request->input('status') === 'active'
                    );
                }
            )
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();
    }

    public function create(array $data): JobCategory
    {
        $data['slug'] = $this->generateSlug($data['name']);
        $data['is_active'] = $data['is_active'] ?? true;

        return JobCategory::create($data);
    }

    public function update(JobCategory $category, array $data): JobCategory
    {
        if (isset($data['name']) && $data['name'] !== $category->name) {
            $data['slug'] = $this->generateSlug($data['name'], $category->id);
        }

        $category->update($data);

        return $category->refresh();
    }

    public function delete(JobCategory $category): void
    {
        if ($category->jobListings()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'This category has jobs assigned to it. Deactivate it instead.',
            ]);
        }

        $category->delete();
    }

    private function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            $baseSlug = 'category';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            JobCategory::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    public function getStatistics(): array
    {
        $categoryCounts = JobCategory::query()
            ->selectRaw('
            COUNT(*) AS total_categories,
            COUNT(*) FILTER (WHERE is_active = true) AS active_categories,
            COUNT(*) FILTER (WHERE is_active = false) AS inactive_categories
        ')
            ->first();

        $totalPublishedJobs = JobListing::query()
            ->where('status', 'published')
            ->count();

        $classifiedPublishedJobs = JobListing::query()
            ->where('status', 'published')
            ->whereNotNull('job_category_id')
            ->count();

        $topCategory = JobCategory::query()
            ->withCount([
                'jobListings as job_count' => function ($query) {
                    $query->where('status', 'published');
                },
            ])
            ->orderByDesc('job_count')
            ->orderBy('name')
            ->first();

        return [
            'total_categories' => (int) ($categoryCounts->total_categories ?? 0),
            'active_categories' => (int) ($categoryCounts->active_categories ?? 0),
            'inactive_categories' => (int) ($categoryCounts->inactive_categories ?? 0),
            'classified_active_jobs' => $classifiedPublishedJobs,
            'total_active_jobs' => $totalPublishedJobs,
            'top_category' => $topCategory && $topCategory->job_count > 0
                ? [
                    'name' => $topCategory->name,
                    'job_count' => (int) $topCategory->job_count,
                ]
                : null,
        ];
    }
}
