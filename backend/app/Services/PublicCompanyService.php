<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PublicCompanyService
{
    public function getApprovedCompanies(
        array $filters = []
    ): LengthAwarePaginator {
        return Company::approved()
            ->withCount([
                'jobListings as open_jobs_count' => function ($query) {
                    $query
                        ->where('status', 'published')
                        ->where(function ($query) {
                            $query->whereNull('closes_at')
                                ->orWhere('closes_at', '>', now());
                        })
                        ->where(function ($query) {
                            $query->whereNull('starts_at')
                                ->orWhereDate('starts_at', '<=', today());
                        });
                },
            ])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'ilike', "%{$search}%")
                        ->orWhere('industry', 'ilike', "%{$search}%");
                });
            })
            ->when($filters['industry'] ?? null, function ($query, $industry) {
                $query->where('industry', 'ilike', "%{$industry}%");
            })
            ->when(
                in_array(
                    $filters['active_hiring'] ?? false,
                    [true, 1, '1', 'true'],
                    true
                ),
                function ($query) {
                    $query->whereHas('jobListings', function ($jobs) {
                        $jobs
                            ->where('status', 'published')
                            ->where(function ($jobs) {
                                $jobs->whereNull('closes_at')
                                    ->orWhere('closes_at', '>', now());
                            })
                            ->where(function ($jobs) {
                                $jobs->whereNull('starts_at')
                                    ->orWhereDate('starts_at', '<=', today());
                            });
                    });
                }
            )
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();
    }

    public function getApprovedCompanyBySlug(string $slug): Company
    {
        return Company::approved()
            ->where('slug', $slug)
            ->withCount([
                'jobListings as open_jobs_count' => function ($query) {
                    $query->where('status', 'published')
                        ->where(function ($query) {
                            $query->whereNull('closes_at')
                                ->orWhere('closes_at', '>', now());
                        })
                        ->where(function ($query) {
                            $query->whereNull('starts_at')
                                ->orWhereDate('starts_at', '<=', today());
                        });
                },
            ])
            ->with([
                'jobListings' => function ($query) {
                    $query->where('status', 'published')
                        ->where(function ($query) {
                            $query->whereNull('closes_at')
                                ->orWhere('closes_at', '>', now());
                        })
                        ->where(function ($query) {
                            $query->whereNull('starts_at')
                                ->orWhereDate('starts_at', '<=', today());
                        })
                        ->with('category')
                        ->orderByDesc('published_at');
                },
          ])
            ->firstOrFail();
    }
}
