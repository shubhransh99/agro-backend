<?php

namespace App\Services\Catalog;

use App\Enums\CatalogGroup;
use App\Models\BrandProduct;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class BrandProductListService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = BrandProduct::query()
            ->published()
            ->with('category')
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('formulation', 'like', "%{$search}%")
                        ->orWhere('registration_no', 'like', "%{$search}%");
                });
            })
            ->when($filters['category'] ?? null, function (Builder $query, string $category): void {
                $query->whereHas('category', function (Builder $query) use ($category): void {
                    $query->where('slug', $category)
                        ->where('catalog_group', CatalogGroup::BrandProducts);
                });
            })
            ->when($filters['crop'] ?? null, function (Builder $query, string $crop): void {
                $query->whereHas('cropSections', function (Builder $query) use ($crop): void {
                    $query->where('crop_slug', $crop);
                });
            });

        $this->applySort($query, $filters['sort'] ?? 'relevance');

        return $query->paginate((int) ($filters['per_page'] ?? 6))->withQueryString();
    }

    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'name_asc' => $query->orderBy('name')->orderBy('id'),
            'name_desc' => $query->orderByDesc('name')->orderByDesc('id'),
            default => $query->orderBy('sort_order')->orderBy('name')->orderBy('id'),
        };
    }
}
