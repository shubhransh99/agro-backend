<?php

namespace App\Http\Resources\Api\V1\NewsMedia;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class EventScheduleResource extends ApiResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'starts_at' => $this->starts_at->toIso8601String(),
            'ends_at' => $this->ends_at?->toIso8601String(),
        ];
    }
}
