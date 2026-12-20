<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['api.key', 'throttle:api.read'])->prefix('v1')->group(function (): void {
    require __DIR__.'/api/system.php';
    require __DIR__.'/api/catalog.php';
});
