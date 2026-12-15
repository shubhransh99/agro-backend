<?php

namespace App\Http\Controllers\Api\System;

use App\Http\Controllers\Controller;
use App\Http\Resources\SystemStatusResource;

class SystemStatusController extends Controller
{
    public function __invoke(): SystemStatusResource
    {
        return SystemStatusResource::make([
            'service' => 'agro-pharma-backend',
            'status' => 'ok',
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
