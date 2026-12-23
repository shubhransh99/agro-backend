<?php

namespace App\Http\Controllers\Api\V1\Newsletter;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Newsletter\StoreNewsletterSubscriptionRequest;
use App\Http\Resources\Api\V1\Newsletter\NewsletterSubscriptionResource;
use App\Services\Newsletter\SubscribeToNewsletterService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class StoreNewsletterSubscriptionController extends Controller
{
    public function __invoke(
        StoreNewsletterSubscriptionRequest $request,
        SubscribeToNewsletterService $service,
    ): JsonResponse {
        $subscription = $service->subscribe($request->validated(), $request);

        return NewsletterSubscriptionResource::make($subscription)
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }
}
