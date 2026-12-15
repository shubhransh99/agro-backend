<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class SystemStatusResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'service' => $this->resource['service'],
            'status' => $this->resource['status'],
            'timestamp' => $this->resource['timestamp'],
        ];
    }
}
