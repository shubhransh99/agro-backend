<?php

namespace App\Http\Resources\Api\V1\Catalog;

use App\Enums\CatalogGroup;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class CatalogFiltersResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $categories = [];

        foreach (CatalogGroup::cases() as $group) {
            $categories[$group->value] = CatalogCategoryResource::collection(
                $this->resource['categories'][$group->value]
            );
        }

        return [
            'categories' => $categories,
            'crops' => CropOptionResource::collection($this->resource['crops']),
        ];
    }
}
