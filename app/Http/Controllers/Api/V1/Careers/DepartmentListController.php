<?php

namespace App\Http\Controllers\Api\V1\Careers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Careers\DepartmentListRequest;
use App\Http\Resources\Api\V1\Careers\DepartmentResource;
use App\Services\Careers\DepartmentListService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DepartmentListController extends Controller
{
    public function __invoke(
        DepartmentListRequest $request,
        DepartmentListService $service,
    ): AnonymousResourceCollection {
        $request->validated();

        return DepartmentResource::collection($service->get())
            ->additional(['success' => true, 'message' => null]);
    }
}
