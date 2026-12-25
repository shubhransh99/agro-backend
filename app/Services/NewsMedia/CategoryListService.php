<?php

namespace App\Services\NewsMedia;

use App\Enums\NewsMediaGroup;
use App\Models\NewsMediaCategory;
use Illuminate\Database\Eloquent\Collection;

class CategoryListService
{
    /**
     * @param  array<string, mixed>  $filters
     * @return Collection<int, NewsMediaCategory>
     */
    public function get(array $filters): Collection
    {
        return NewsMediaCategory::query()
            ->active()
            ->when($filters['group'] ?? null, fn ($query, string $group) => $query->forGroup(NewsMediaGroup::from($group)))
            ->orderBy('group')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->orderBy('id')
            ->get();
    }
}
