<?php

namespace App\Http\Controllers\Api\V1\Leads;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Leads\StoreProductLeadRequest;
use App\Http\Resources\Api\V1\Leads\LeadSubmissionResource;
use App\Services\Leads\CreateProductLeadService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class StoreProductLeadController extends Controller
{
    public function __invoke(
        StoreProductLeadRequest $request,
        CreateProductLeadService $service,
    ): JsonResponse {
        $lead = $service->create($request->validated(), $request);

        return LeadSubmissionResource::make($lead)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
