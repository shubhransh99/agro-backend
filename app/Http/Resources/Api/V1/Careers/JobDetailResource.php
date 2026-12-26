<?php

namespace App\Http\Resources\Api\V1\Careers;

use Illuminate\Http\Request;

class JobDetailResource extends JobListResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'overview' => $this->sanitized_overview,
            'primary_duties' => $this->sanitized_primary_duties,
            'qualifications' => $this->sanitized_qualifications,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'related' => JobListResource::collection($this->whenLoaded('relatedJobs')),
        ];
    }
}
