<?php

namespace App\Http\Resources\Api\V1\Newsletter;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class NewsletterSubscriptionResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'status' => 'accepted',
        ];
    }
}
