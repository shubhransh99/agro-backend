<?php

namespace App\Http\Resources\Api\V1\Catalog;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandProductListResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'thumbnail_url' => Storage::disk('public')->url($this->thumbnail_image),
            'short_description' => $this->short_description,
            'formulation' => $this->formulation,
            'pack_sizes' => $this->pack_sizes,
            'registration_no' => $this->registration_no,
            'category' => CatalogCategoryResource::make($this->category),
        ];
    }
}
