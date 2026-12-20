<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Catalog\CatalogTableListRequest;
use App\Http\Resources\Api\V1\Catalog\BulkProductItemResource;
use App\Services\Catalog\BulkProductListService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BulkProductListController extends Controller
{
    public function __invoke(
        CatalogTableListRequest $request,
        BulkProductListService $service,
    ): AnonymousResourceCollection {
        return BulkProductItemResource::collection($service->paginate($request->validated()))
            ->additional([
                'success' => true,
                'message' => null,
            ]);
    }
}
