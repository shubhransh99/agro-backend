<?php

namespace App\Http\Resources\Api\V1\Catalog;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class CropOptionResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->crop_name,
            'slug' => $this->crop_slug,
        ];
    }
}
