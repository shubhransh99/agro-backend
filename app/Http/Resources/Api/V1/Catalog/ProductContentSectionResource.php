<?php

namespace App\Http\Resources\Api\V1\Catalog;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class ProductContentSectionResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'heading' => $this->heading,
            'content' => $this->sanitized_content,
        ];
    }
}
