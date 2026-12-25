<?php

namespace App\Http\Resources\Api\V1\NewsMedia;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class NewsMediaCategoryResource extends ApiResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'group' => $this->group->value,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
        ];
    }
}
