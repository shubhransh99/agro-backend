<?php

namespace App\Services\NewsMedia;

use App\Models\GalleryImage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GalleryListService
{
    /** @param array<string, mixed> $filters */
    public function paginate(array $filters): LengthAwarePaginator
    {
        return GalleryImage::query()
            ->active()
            ->global()
            ->with([
                'event' => fn ($query) => $query->publiclyVisible(),
            ])
            ->orderBy('global_sort_order')
            ->orderBy('id')
            ->paginate((int) ($filters['per_page'] ?? 30))
            ->withQueryString();
    }
}
