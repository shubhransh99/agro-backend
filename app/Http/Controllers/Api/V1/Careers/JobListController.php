<?php

namespace App\Http\Controllers\Api\V1\Careers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Careers\JobListRequest;
use App\Http\Resources\Api\V1\Careers\JobListResource;
use App\Services\Careers\JobListService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class JobListController extends Controller
{
    public function __invoke(JobListRequest $request, JobListService $service): AnonymousResourceCollection
    {
        return JobListResource::collection($service->paginate($request->validated()))
            ->additional(['success' => true, 'message' => null]);
    }
}
