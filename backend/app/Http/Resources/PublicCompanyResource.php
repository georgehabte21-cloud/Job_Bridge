<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicCompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'website' => $this->website,
            'industry' => $this->industry,
            'location' => $this->location,
            'logo_path' => $this->logo_path,
            'open_jobs_count' => (int) $this->open_jobs_count,
            'open_jobs' => JobListingResource::collection(
                $this->whenLoaded('jobListings')
            ),
        ];
    }
}
