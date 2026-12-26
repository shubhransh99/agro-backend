<?php

namespace App\Services\Careers;

use App\Models\JobOpening;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class JobListService
{
    /** @param array<string, mixed> $filters */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = JobOpening::query()
            ->publiclyOpen()
            ->with('department')
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('location_city', 'like', "%{$search}%")
                        ->orWhere('location_region', 'like', "%{$search}%")
                        ->orWhereHas('department', fn (Builder $query): Builder => $query->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['department'] ?? null, function (Builder $query, string $department): void {
                $query->whereHas('department', fn (Builder $query): Builder => $query->where('slug', $department));
            })
            ->when($filters['work_mode'] ?? null, fn (Builder $query, string $mode): Builder => $query->where('work_mode', $mode))
            ->when(
                $filters['employment_type'] ?? null,
                fn (Builder $query, string $type): Builder => $query->where('employment_type', $type),
            );

        $this->applySort($query, $filters['sort'] ?? 'relevance');

        return $query->paginate((int) ($filters['per_page'] ?? 12))->withQueryString();
    }

    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'newest' => $query->orderByDesc('published_at')->orderByDesc('id'),
            'deadline_asc' => $query->orderByRaw('application_deadline IS NULL')
                ->orderBy('application_deadline')
                ->orderBy('sort_order')
                ->orderBy('id'),
            'title_asc' => $query->orderBy('title')->orderBy('id'),
            'title_desc' => $query->orderByDesc('title')->orderByDesc('id'),
            default => $query->orderBy('sort_order')
                ->orderByDesc('published_at')
                ->orderByDesc('id'),
        };
    }
}
