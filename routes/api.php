<?php

use Illuminate\Support\Facades\Route;

Route::middleware('api.key')->prefix('v1')->group(function (): void {
    require __DIR__.'/api/system.php';
});
