<?php

use App\Http\Controllers\Api\V1\SiteSettings\GetSiteSettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/site-settings', GetSiteSettingsController::class)
    ->name('api.v1.site-settings.show');
