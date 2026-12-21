<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'job_listing_id' => $this->job_listing_id,
            'user_id' => $this->user_id,
            'cv_original_name' => $this->cv_original_name,
            'cover_letter' => $this->cover_letter,
            'status' => $this->status,
            'applied_at' => $this->applied_at,
            'created_at' => $this->created_at,
            'applicant' => $this->whenLoaded('applicant', function () {
                return [
                    'id' => $this->applicant->id,
                    'name' => $this->applicant->name,
                    'email' => $this->applicant->email,
                ];
            }),
            'job' => $this->whenLoaded(
                'jobListing',
                function () {
                    $job = $this->jobListing;

                    return [
                        'id' => $job->id,
                        'title' => $job->title,
                        'slug' => $job->slug,
                        'location' => $job->location,
                        'employment_type' => $job->employment_type,
                        'workplace_type' => $job->workplace_type,

                        'company' => $job->company ? [
                            'id' => $job->company->id,
                            'name' => $job->company->name,
                            'slug' => $job->company->slug,
                        ] : null,

                        'category' => $job->category?->name,
                    ];
                }
            ),
        ];
    }
}
