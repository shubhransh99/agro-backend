<?php

namespace App\Http\Controllers\Api\V1\NewsMedia;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\NewsMedia\EventShowRequest;
use App\Http\Resources\Api\V1\NewsMedia\EventDetailResource;
use App\Services\NewsMedia\EventShowService;

class EventShowController extends Controller
{
    public function __invoke(EventShowRequest $request, EventShowService $service): EventDetailResource
    {
        return EventDetailResource::make($service->findBySlug($request->validated('slug')));
    }
}
