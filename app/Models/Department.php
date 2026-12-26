<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Department extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'sort_order',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function (Department $department): void {
            if (! array_key_exists('sort_order', $department->getAttributes()) || $department->getAttribute('sort_order') === null) {
                $department->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });

        static::saving(function (Department $department): void {
            if (
                $department->exists
                && $department->isDirty('is_active')
                && ! $department->is_active
            ) {
                if (DB::transactionLevel() > 0) {
                    static::query()->whereKey($department->getKey())->lockForUpdate()->first();
                }

                if ($department->jobs()->publiclyOpen()->exists()) {
                    throw ValidationException::withMessages([
                        'is_active' => 'A department with publicly open jobs cannot be deactivated.',
                    ]);
                }
            }
        });
    }

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(JobOpening::class);
    }

    public function hasJobs(): bool
    {
        return $this->jobs()->exists();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
