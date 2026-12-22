<?php

namespace App\Models;

use App\Enums\ContactInquiryStatus;
use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    protected $fillable = [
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
            'status' => ContactInquiryStatus::class,
        ];
    }
}
