<?php

namespace App\Services\Catalog;

use App\Enums\CatalogGroup;
use App\Models\CatalogCategory;
use App\Models\ProductCropSection;
use Illuminate\Database\Eloquent\Builder;

class CatalogFiltersService
{
    /**
     * @return array<string, mixed>
     */
    public function get(): array
    {
        $categories = CatalogCategory::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->groupBy(fn (CatalogCategory $category): string => $category->catalog_group->value);

        $groups = [];
        foreach (CatalogGroup::cases() as $group) {
            $groups[$group->value] = $categories->get($group->value, collect())->values();
        }

        return [
            'categories' => $groups,
            'crops' => ProductCropSection::query()
                ->whereHas('product', fn (Builder $query): Builder => $query->published())
                ->select(['crop_name', 'crop_slug'])
                ->distinct()
                ->orderBy('crop_name')
                ->orderBy('crop_slug')
                ->get(),
        ];
    }
}
