<?php

namespace App\Http\Resources\Api\V1\Leads;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class LeadSubmissionResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getKey(),
            'status' => $this->resource->status->value,
            'submitted_at' => $this->resource->created_at?->toISOString(),
        ];
    }
}
