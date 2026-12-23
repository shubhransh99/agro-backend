<?php

namespace App\Models;

use App\Enums\NewsletterSubscriptionStatus;
use Illuminate\Database\Eloquent\Model;

class NewsletterSubscription extends Model
{
    protected $fillable = [
        'email',
        'status',
        'terms_accepted',
        'source',
        'subscribed_at',
        'unsubscribed_at',
        'ip_address',
        'user_agent',
    ];

    protected static function booted(): void
    {
        static::creating(function (NewsletterSubscription $subscription): void {
            if (
                $subscription->status === NewsletterSubscriptionStatus::Subscribed
                && $subscription->subscribed_at === null
            ) {
                $subscription->subscribed_at = now();
            }
        });

        static::updating(function (NewsletterSubscription $subscription): void {
            if (! $subscription->isDirty('status')) {
                return;
            }

            if ($subscription->status === NewsletterSubscriptionStatus::Unsubscribed) {
                $subscription->unsubscribed_at = now();

                return;
            }

            $subscription->subscribed_at = now();
            $subscription->unsubscribed_at = null;
        });
    }

    protected function casts(): array
    {
        return [
            'status' => NewsletterSubscriptionStatus::class,
            'terms_accepted' => 'boolean',
            'subscribed_at' => 'datetime',
            'unsubscribed_at' => 'datetime',
        ];
    }
}
