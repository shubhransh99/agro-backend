<?php

namespace App\Http\Controllers\Api\V1\NewsMedia;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\NewsMedia\GalleryListRequest;
use App\Http\Resources\Api\V1\NewsMedia\GalleryImageResource;
use App\Services\NewsMedia\GalleryListService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GalleryListController extends Controller
{
    public function __invoke(GalleryListRequest $request, GalleryListService $service): AnonymousResourceCollection
    {
        return GalleryImageResource::collection($service->paginate($request->validated()))
            ->additional(['success' => true, 'message' => null]);
    }
}
