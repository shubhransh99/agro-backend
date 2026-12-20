<?php

use App\Http\Controllers\Api\V1\Catalog\BrandProductListController;
use App\Http\Controllers\Api\V1\Catalog\BrandProductShowController;
use App\Http\Controllers\Api\V1\Catalog\BulkProductListController;
use App\Http\Controllers\Api\V1\Catalog\CatalogFiltersController;
use App\Http\Controllers\Api\V1\Catalog\ExportProductListController;
use App\Http\Controllers\Api\V1\Catalog\TechnicalGradeListController;
use Illuminate\Support\Facades\Route;

Route::prefix('catalog')->name('api.v1.catalog.')->group(function (): void {
    Route::get('/filters', CatalogFiltersController::class)->name('filters');
    Route::get('/brand-products', BrandProductListController::class)->name('brand-products.index');
    Route::get('/brand-products/{slug}', BrandProductShowController::class)->name('brand-products.show');
    Route::get('/technical-grade', TechnicalGradeListController::class)->name('technical-grade.index');
    Route::get('/bulk-products', BulkProductListController::class)->name('bulk-products.index');
    Route::get('/exports', ExportProductListController::class)->name('exports.index');
});
