<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Catalog\CatalogTableListRequest;
use App\Http\Resources\Api\V1\Catalog\ExportProductItemResource;
use App\Services\Catalog\ExportProductListService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ExportProductListController extends Controller
{
    public function __invoke(
        CatalogTableListRequest $request,
        ExportProductListService $service,
    ): AnonymousResourceCollection {
        return ExportProductItemResource::collection($service->paginate($request->validated()))
            ->additional([
                'success' => true,
                'message' => null,
            ]);
    }
}
