<?php

namespace App\Models;

use App\Enums\ProductHighlightType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductHighlight extends Model
{
    protected $fillable = [
        'product_id',
        'type',
        'title',
        'description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'type' => ProductHighlightType::class,
            'sort_order' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(BrandProduct::class, 'product_id');
    }
}
