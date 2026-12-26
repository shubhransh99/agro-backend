<?php

namespace App\Http\Resources\Api\V1\Careers;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class DepartmentResource extends ApiResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'open_jobs_count' => $this->when(
                isset($this->resource->open_jobs_count),
                fn (): int => (int) $this->resource->open_jobs_count,
            ),
        ];
    }
}
