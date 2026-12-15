<?php

use App\Http\Controllers\Api\System\SystemStatusController;
use Illuminate\Support\Facades\Route;

Route::get('/status', SystemStatusController::class)->name('api.v1.status');
