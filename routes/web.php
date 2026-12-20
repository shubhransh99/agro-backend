<?php

use App\Http\Controllers\OpenApiDocsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('openapi.docs')->group(function (): void {
    Route::get('/docs/api', [OpenApiDocsController::class, 'index'])->name('docs.api');
    Route::get('/docs/openapi.yaml', [OpenApiDocsController::class, 'specification'])->name('docs.openapi');
});
