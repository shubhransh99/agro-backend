<?php

namespace App\Http\Controllers\Api\V1\NewsMedia;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\NewsMedia\EventListRequest;
use App\Http\Resources\Api\V1\NewsMedia\EventListResource;
use App\Services\NewsMedia\EventListService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EventListController extends Controller
{
    public function __invoke(EventListRequest $request, EventListService $service): AnonymousResourceCollection
    {
        return EventListResource::collection($service->paginate($request->validated()))
            ->additional(['success' => true, 'message' => null]);
    }
}
