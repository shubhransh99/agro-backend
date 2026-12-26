<?php

namespace App\Http\Controllers\Api\V1\Careers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Careers\JobShowRequest;
use App\Http\Resources\Api\V1\Careers\JobDetailResource;
use App\Services\Careers\JobShowService;

class JobShowController extends Controller
{
    public function __invoke(JobShowRequest $request, JobShowService $service): JobDetailResource
    {
        return JobDetailResource::make($service->findBySlug($request->validated('slug')));
    }
}
