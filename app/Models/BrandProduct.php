<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use App\Models\Concerns\DeletesPublicFiles;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class BrandProduct extends Model
{
    use DeletesPublicFiles;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'thumbnail_image',
        'msds_path',
        'short_description',
        'formulation',
        'pack_sizes',
        'registration_no',
        'status',
        'sort_order',
        'meta_title',
        'meta_description',
    ];

    /** @var array<int, string> */
    private array $publicFilesPendingDeletion = [];

    protected static function booted(): void
    {
        static::saving(function (BrandProduct $product): void {
            if ($product->status !== PublicationStatus::Published) {
                return;
            }

            $errors = [];

            if (blank($product->thumbnail_image)) {
                $errors['thumbnail_image'] = 'A thumbnail is required before publishing.';
            }

            if (blank($product->msds_path)) {
                $errors['msds_path'] = 'An MSDS PDF is required before publishing.';
            }

            if ($errors !== []) {
                throw ValidationException::withMessages($errors);
            }
        });

        static::updated(function (BrandProduct $product): void {
            $replacedFiles = collect(['thumbnail_image', 'msds_path'])
                ->filter(fn (string $attribute): bool => $product->wasChanged($attribute))
                ->map(fn (string $attribute): mixed => $product->getRawOriginal($attribute));

            $product->deletePublicFiles($replacedFiles);
        });

        static::deleting(function (BrandProduct $product): void {
            $product->publicFilesPendingDeletion = collect([
                $product->thumbnail_image,
                $product->msds_path,
            ])->filter()->all();
        });

        static::deleted(function (BrandProduct $product): void {
            $product->deletePublicFiles($product->publicFilesPendingDeletion);
        });
    }

    protected function casts(): array
    {
        return [
            'pack_sizes' => 'array',
            'status' => PublicationStatus::class,
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CatalogCategory::class, 'category_id');
    }

    public function activeIngredients(): HasMany
    {
        return $this->hasMany(ProductActiveIngredient::class, 'product_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function highlights(): HasMany
    {
        return $this->hasMany(ProductHighlight::class, 'product_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function contentSections(): HasMany
    {
        return $this->hasMany(ProductContentSection::class, 'product_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function cropSections(): HasMany
    {
        return $this->hasMany(ProductCropSection::class, 'product_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PublicationStatus::Published);
    }
}
