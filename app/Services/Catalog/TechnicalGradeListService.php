<?php

namespace App\Services\Catalog;

use App\Enums\CatalogGroup;
use App\Models\TechnicalGradeItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class TechnicalGradeListService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = TechnicalGradeItem::query()
            ->published()
            ->with('category');

        $this->applyFilters($query, $filters);
        $this->applySort($query, $filters['sort'] ?? 'relevance');

        return $query->paginate((int) ($filters['per_page'] ?? 15))->withQueryString();
    }

    /** @param array<string, mixed> $filters */
    private function applyFilters(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? null, function (Builder $query, string $search): void {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('class_name', 'like', "%{$search}%")
                    ->orWhere('cas_number', 'like', "%{$search}%");
            });
        })->when($filters['category'] ?? null, function (Builder $query, string $category): void {
            $query->whereHas('category', fn (Builder $query): Builder => $query
                ->where('slug', $category)
                ->where('catalog_group', CatalogGroup::TechnicalGrade));
        });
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
