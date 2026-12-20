<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Catalog\BrandProductListRequest;
use App\Http\Resources\Api\V1\Catalog\BrandProductListResource;
use App\Services\Catalog\BrandProductListService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BrandProductListController extends Controller
{
    public function __invoke(
        BrandProductListRequest $request,
        BrandProductListService $service,
    ): AnonymousResourceCollection {
        return BrandProductListResource::collection($service->paginate($request->validated()))
            ->additional([
                'success' => true,
                'message' => null,
            ]);
    }
}
