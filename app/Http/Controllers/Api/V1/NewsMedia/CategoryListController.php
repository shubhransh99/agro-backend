<?php

namespace App\Http\Controllers\Api\V1\NewsMedia;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\NewsMedia\CategoryListRequest;
use App\Http\Resources\Api\V1\NewsMedia\NewsMediaCategoryResource;
use App\Services\NewsMedia\CategoryListService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryListController extends Controller
{
    public function __invoke(CategoryListRequest $request, CategoryListService $service): AnonymousResourceCollection
    {
        return NewsMediaCategoryResource::collection($service->get($request->validated()))
            ->additional(['success' => true, 'message' => null]);
    }
}
