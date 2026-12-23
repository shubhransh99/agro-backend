<?php

namespace App\Services\SiteSettings;

use App\Models\SiteSetting;

class GetSiteSettingsService
{
    public function get(): SiteSetting
    {
        return SiteSetting::query()->findOrFail(SiteSetting::SINGLETON_ID);
    }
}
