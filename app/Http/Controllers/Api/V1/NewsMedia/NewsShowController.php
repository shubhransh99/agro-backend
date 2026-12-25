<?php

namespace App\Http\Controllers\Api\V1\NewsMedia;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\NewsMedia\NewsShowRequest;
use App\Http\Resources\Api\V1\NewsMedia\NewsDetailResource;
use App\Services\NewsMedia\NewsShowService;

class NewsShowController extends Controller
{
    public function __invoke(NewsShowRequest $request, NewsShowService $service): NewsDetailResource
    {
        return NewsDetailResource::make($service->findBySlug($request->validated('slug')));
    }
}
