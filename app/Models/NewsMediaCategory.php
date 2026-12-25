<?php

namespace App\Models;

use App\Enums\NewsMediaGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class NewsMediaCategory extends Model
{
    protected $fillable = [
        'group',
        'name',
        'slug',
        'description',
        'sort_order',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function (NewsMediaCategory $category): void {
            if (array_key_exists('sort_order', $category->getAttributes()) && $category->getAttribute('sort_order') !== null) {
                return;
            }

            $category->sort_order = (int) static::query()
                ->where('group', $category->group)
                ->max('sort_order') + 1;
        });

        static::saving(function (NewsMediaCategory $category): void {
            if (! $category->exists || ! $category->isDirty('group')) {
                return;
            }

            $hasIncompatibleItems = match ($category->group) {
                NewsMediaGroup::News => $category->events()->exists(),
                NewsMediaGroup::Event => $category->newsPosts()->exists(),
            };

            if ($hasIncompatibleItems) {
                throw ValidationException::withMessages([
                    'group' => 'The category group cannot be changed while it contains incompatible items.',
                ]);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'group' => NewsMediaGroup::class,
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function newsPosts(): HasMany
    {
        return $this->hasMany(NewsPost::class, 'category_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'category_id');
    }

    public function hasItems(): bool
    {
        return $this->newsPosts()->exists() || $this->events()->exists();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeForGroup(Builder $query, NewsMediaGroup $group): Builder
    {
        return $query->where('group', $group);
    }
}
