<?php

namespace App\Http\Controllers\Api\V1\Leads;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Leads\StoreContactInquiryRequest;
use App\Http\Resources\Api\V1\Leads\LeadSubmissionResource;
use App\Services\Leads\CreateContactInquiryService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class StoreContactInquiryController extends Controller
{
    public function __invoke(
        StoreContactInquiryRequest $request,
        CreateContactInquiryService $service,
    ): JsonResponse {
        $inquiry = $service->create($request->validated(), $request);

        return LeadSubmissionResource::make($inquiry)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
