<?php

namespace App\Services\NewsMedia;

use App\Enums\NewsMediaGroup;
use App\Models\Event;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class EventListService
{
    /** @param array<string, mixed> $filters */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $upcoming = $filters['upcoming'] ?? true;

        $query = Event::query()
            ->publishedList()
            ->with('category')
            ->withMin('schedules as first_starts_at', 'starts_at')
            ->when($filters['category'] ?? null, function (Builder $query, string $category): void {
                $query->whereHas('category', function (Builder $query) use ($category): void {
                    $query->where('slug', $category)->where('group', NewsMediaGroup::Event);
                });
            })
            ->when($upcoming || isset($filters['from']) || isset($filters['to']), function (Builder $query) use ($filters, $upcoming): void {
                $query->whereHas('schedules', function (Builder $query) use ($filters, $upcoming): void {
                    if ($upcoming) {
                        $query->where('starts_at', '>=', now());
                    }

                    if (filled($filters['from'] ?? null)) {
                        $query->whereDate('starts_at', '>=', $filters['from']);
                    }

                    if (filled($filters['to'] ?? null)) {
                        $query->whereDate('starts_at', '<=', $filters['to']);
                    }
                });
            });

        $this->applySort($query, $filters['sort'] ?? 'soonest');

        return $query->paginate((int) ($filters['per_page'] ?? 10))->withQueryString();
    }

    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'latest' => $query->orderByDesc('first_starts_at')->orderBy('sort_order')->orderBy('id'),
            'title_asc' => $query->orderBy('title')->orderBy('id'),
            'title_desc' => $query->orderByDesc('title')->orderByDesc('id'),
            default => $query->orderBy('first_starts_at')->orderBy('sort_order')->orderBy('id'),
        };
    }
}
