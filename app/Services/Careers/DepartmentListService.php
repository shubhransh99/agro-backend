<?php

namespace App\Services\Careers;

use App\Models\Department;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class DepartmentListService
{
    /** @return Collection<int, Department> */
    public function get(): Collection
    {
        return Department::query()
            ->active()
            ->withCount([
                'jobs as open_jobs_count' => fn (Builder $query): Builder => $query->publiclyOpen(),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->orderBy('id')
            ->get();
    }
}
