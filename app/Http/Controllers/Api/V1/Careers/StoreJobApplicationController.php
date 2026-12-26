<?php

namespace App\Http\Controllers\Api\V1\Careers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Careers\StoreJobApplicationRequest;
use App\Http\Resources\Api\V1\Careers\JobApplicationResource;
use App\Services\Careers\CreateJobApplicationService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class StoreJobApplicationController extends Controller
{
    public function __invoke(
        StoreJobApplicationRequest $request,
        CreateJobApplicationService $service,
    ): JsonResponse {
        $application = $service->create($request->validated(), $request);

        return JobApplicationResource::make($application)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
