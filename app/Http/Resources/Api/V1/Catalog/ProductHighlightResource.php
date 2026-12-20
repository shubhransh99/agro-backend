<?php

namespace App\Http\Resources\Api\V1\Catalog;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class ProductHighlightResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type->value,
            'title' => $this->title,
            'description' => $this->description,
        ];
    }
}
