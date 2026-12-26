<?php

use App\Http\Controllers\Api\V1\Careers\StoreJobApplicationController;
use Illuminate\Support\Facades\Route;

Route::post('/careers/jobs/{slug}/applications', StoreJobApplicationController::class)
    ->name('api.v1.careers.applications.store');
