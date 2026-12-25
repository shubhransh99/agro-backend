<?php

use App\Http\Controllers\Api\V1\NewsMedia\CategoryListController;
use App\Http\Controllers\Api\V1\NewsMedia\EventListController;
use App\Http\Controllers\Api\V1\NewsMedia\EventShowController;
use App\Http\Controllers\Api\V1\NewsMedia\GalleryListController;
use App\Http\Controllers\Api\V1\NewsMedia\NewsListController;
use App\Http\Controllers\Api\V1\NewsMedia\NewsShowController;
use Illuminate\Support\Facades\Route;

Route::prefix('news-media')->name('api.v1.news-media.')->group(function (): void {
    Route::get('/categories', CategoryListController::class)->name('categories.index');
    Route::get('/news', NewsListController::class)->name('news.index');
    Route::get('/news/{slug}', NewsShowController::class)->name('news.show');
    Route::get('/events', EventListController::class)->name('events.index');
    Route::get('/events/{slug}', EventShowController::class)->name('events.show');
    Route::get('/gallery', GalleryListController::class)->name('gallery.index');
});
