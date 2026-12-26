<?php

namespace App\Http\Resources\Api\V1\Careers;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class JobListResource extends ApiResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'status' => $this->status->value,
            'department' => DepartmentResource::make($this->whenLoaded('department')),
            'location' => [
                'display' => $this->location,
                'city' => $this->location_city,
                'region' => $this->location_region,
                'country' => $this->location_country,
            ],
            'work_mode' => $this->work_mode?->value,
            'employment_type' => $this->employment_type?->value,
            'published_at' => $this->published_at?->toIso8601String(),
            'application_deadline' => $this->application_deadline?->toIso8601String(),
            'is_accepting_applications' => $this->resource->isAcceptingApplications(),
        ];
    }
}
