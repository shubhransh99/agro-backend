<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Catalog\CatalogTableListRequest;
use App\Http\Resources\Api\V1\Catalog\TechnicalGradeItemResource;
use App\Services\Catalog\TechnicalGradeListService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TechnicalGradeListController extends Controller
{
    public function __invoke(
        CatalogTableListRequest $request,
        TechnicalGradeListService $service,
    ): AnonymousResourceCollection {
        return TechnicalGradeItemResource::collection($service->paginate($request->validated()))
            ->additional([
                'success' => true,
                'message' => null,
            ]);
    }
}
