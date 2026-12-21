<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobListingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'company_name' => $this->whenLoaded(
                'company',
                fn () => $this->company->name
            ),
            'job_category_id' => $this->job_category_id,
            'category' => $this->whenLoaded(
                'category',
                fn () => [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'slug' => $this->category->slug,
                ]
            ),
            'created_by' => $this->created_by,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'responsibilities' => $this->responsibilities,
            'requirements' => $this->requirements,
            'location' => $this->location,
            'employment_type' => $this->employment_type,
            'workplace_type' => $this->workplace_type,
            'salary_min' => $this->salary_min,
            'salary_max' => $this->salary_max,
            'salary_currency' => $this->salary_currency,
            'status' => $this->status,
            'published_at' => $this->published_at,
            'closes_at' => $this->closes_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'starts_at' => $this->starts_at,
        ];
    }
}
