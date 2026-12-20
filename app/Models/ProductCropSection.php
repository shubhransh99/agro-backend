<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductCropSection extends Model
{
    protected $table = 'product_crop_recommendations';

    protected $fillable = [
        'product_id',
        'crop_name',
        'disease',
        'formulation',
        'dilution',
        'phi',
        'sort_order',
    ];

    protected static function booted(): void
    {
        static::saving(function (ProductCropSection $section): void {
            $slug = Str::slug($section->crop_name);

            if ($slug === '') {
                throw ValidationException::withMessages([
                    'crop_name' => 'The crop name must contain at least one letter or number that can be used in a URL.',
                ]);
            }

            $section->crop_slug = $slug;
        });
    }

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(BrandProduct::class, 'product_id');
    }
}
