<?php

namespace App\Models;

use App\Enums\ProductLeadStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductLead extends Model
{
    protected $fillable = [
        'product_id',
        'product_name_snapshot',
        'full_name',
        'email',
        'message',
        'terms_accepted',
        'status',
        'internal_notes',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'terms_accepted' => 'boolean',
            'status' => ProductLeadStatus::class,
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(BrandProduct::class, 'product_id');
    }
}
