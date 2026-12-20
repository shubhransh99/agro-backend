<?php

namespace App\Http\Controllers\Api\V1\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Catalog\BrandProductShowRequest;
use App\Http\Resources\Api\V1\Catalog\BrandProductDetailResource;
use App\Services\Catalog\BrandProductShowService;

class BrandProductShowController extends Controller
{
    public function __invoke(
        BrandProductShowRequest $request,
        BrandProductShowService $service,
    ): BrandProductDetailResource {
        return BrandProductDetailResource::make(
            $service->get($request->validated('slug'))
        );
    }
}
