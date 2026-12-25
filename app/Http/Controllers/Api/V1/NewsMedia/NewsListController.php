<?php

namespace App\Http\Controllers\Api\V1\NewsMedia;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\NewsMedia\NewsListRequest;
use App\Http\Resources\Api\V1\NewsMedia\NewsListResource;
use App\Services\NewsMedia\NewsListService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NewsListController extends Controller
{
    public function __invoke(NewsListRequest $request, NewsListService $service): AnonymousResourceCollection
    {
        return NewsListResource::collection($service->paginate($request->validated()))
            ->additional(['success' => true, 'message' => null]);
    }
}
