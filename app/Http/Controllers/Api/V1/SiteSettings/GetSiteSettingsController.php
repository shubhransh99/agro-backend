<?php

namespace App\Http\Controllers\Api\V1\SiteSettings;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\SiteSettings\SiteSettingsResource;
use App\Services\SiteSettings\GetSiteSettingsService;

class GetSiteSettingsController extends Controller
{
    public function __invoke(GetSiteSettingsService $service): SiteSettingsResource
    {
        return SiteSettingsResource::make($service->get());
    }
}
