<?php

use Illuminate\Support\Facades\Route;

Route::middleware('api.key')->prefix('v1')->group(function (): void {
    Route::middleware('throttle:api.read')->group(function (): void {
        require __DIR__.'/api/system.php';
        require __DIR__.'/api/catalog.php';
        require __DIR__.'/api/news-media.php';
        require __DIR__.'/api/site-settings.php';
        require __DIR__.'/api/careers.php';
    });

    Route::middleware('throttle:api.submissions')->group(function (): void {
        require __DIR__.'/api/leads.php';
        require __DIR__.'/api/newsletter.php';
        require __DIR__.'/api/career-applications.php';
    });
});
