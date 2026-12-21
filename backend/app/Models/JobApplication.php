<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'job_listing_id',
    'user_id',
    'cv_path',
    'cv_original_name',
    'cover_letter',
    'status',
    'applied_at',
])]
class JobApplication extends Model
{
    protected function casts(): array
    {
        return [
            'applied_at' => 'datetime',
        ];
    }
    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class);
    }

    /**
     * The job seeker who submitted this application.
     */
    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
