<?php

namespace App\Http\Resources\Api\V1\Careers;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class JobApplicationResource extends ApiResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'reference' => $this->reference,
            'status' => 'received',
            'submitted_at' => $this->created_at?->toISOString(),
        ];
    }
}
