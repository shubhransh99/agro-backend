<?php

namespace App\Services\Newsletter;

use App\Enums\NewsletterSubscriptionStatus;
use App\Models\NewsletterSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscribeToNewsletterService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function subscribe(array $data, Request $request): NewsletterSubscription
    {
        return DB::transaction(function () use ($data, $request): NewsletterSubscription {
            $subscription = NewsletterSubscription::query()->createOrFirst(
                ['email' => $data['email']],
                [
                    'status' => NewsletterSubscriptionStatus::Subscribed,
                    'terms_accepted' => true,
                    'source' => 'footer',
                    'subscribed_at' => now(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $this->userAgent($request),
                ],
            );

            if ($subscription->wasRecentlyCreated) {
                return $subscription;
            }

            $subscription = NewsletterSubscription::query()
                ->whereKey($subscription->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($subscription->status === NewsletterSubscriptionStatus::Subscribed) {
                return $subscription;
            }

            $subscription->fill([
                'status' => NewsletterSubscriptionStatus::Subscribed,
                'terms_accepted' => true,
                'source' => 'footer',
                'ip_address' => $request->ip(),
                'user_agent' => $this->userAgent($request),
            ]);
            $subscription->save();

            return $subscription;
        });
    }

    private function userAgent(Request $request): ?string
    {
        $userAgent = $request->userAgent();

        return $userAgent === null ? null : Str::substr($userAgent, 0, 1000);
    }
}
