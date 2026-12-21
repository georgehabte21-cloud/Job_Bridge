<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'company_id',
    'job_category_id',
    'created_by',
    'title',
    'slug',
    'description',
    'responsibilities',
    'requirements',
    'location',
    'employment_type',
    'workplace_type',
    'salary_min',
    'salary_max',
    'salary_currency',
    'status',
    'published_at',
    'starts_at',
    'closes_at',
])]
class JobListing extends Model
{
    protected function casts(): array
    {
        return [
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
            'published_at' => 'datetime',
            'closes_at' => 'datetime',
            'starts_at' => 'date:Y-m-d',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            JobCategory::class,
            'job_category_id'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Applications submitted for this job listing.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}
