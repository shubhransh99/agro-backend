<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Catalog\CatalogFiltersRequest;
use App\Http\Resources\Api\V1\Catalog\CatalogFiltersResource;
use App\Services\Catalog\CatalogFiltersService;

class CatalogFiltersController extends Controller
{
    public function __invoke(
        CatalogFiltersRequest $request,
        CatalogFiltersService $service,
    ): CatalogFiltersResource {
        return CatalogFiltersResource::make($service->get());
    }
}
