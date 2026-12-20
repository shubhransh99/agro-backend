<?php

namespace App\Models;

use App\Enums\CatalogGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CatalogCategory extends Model
{
    protected $fillable = [
        'catalog_group',
        'name',
        'slug',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'catalog_group' => CatalogGroup::class,
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function brandProducts(): HasMany
    {
        return $this->hasMany(BrandProduct::class, 'category_id');
    }

    public function technicalGradeItems(): HasMany
    {
        return $this->hasMany(TechnicalGradeItem::class, 'category_id');
    }

    public function bulkProductItems(): HasMany
    {
        return $this->hasMany(BulkProductItem::class, 'category_id');
    }

    public function exportProductItems(): HasMany
    {
        return $this->hasMany(ExportProductItem::class, 'category_id');
    }

    public function hasCatalogItems(): bool
    {
        return $this->brandProducts()->exists()
            || $this->technicalGradeItems()->exists()
            || $this->bulkProductItems()->exists()
            || $this->exportProductItems()->exists();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeForGroup(Builder $query, CatalogGroup $group): Builder
    {
        return $query->where('catalog_group', $group);
    }
}
