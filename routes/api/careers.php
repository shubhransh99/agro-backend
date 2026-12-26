<?php

use App\Http\Controllers\Api\V1\Careers\DepartmentListController;
use App\Http\Controllers\Api\V1\Careers\JobListController;
use App\Http\Controllers\Api\V1\Careers\JobShowController;
use Illuminate\Support\Facades\Route;

Route::prefix('careers')->name('api.v1.careers.')->group(function (): void {
    Route::get('/departments', DepartmentListController::class)->name('departments.index');
    Route::get('/jobs', JobListController::class)->name('jobs.index');
    Route::get('/jobs/{slug}', JobShowController::class)->name('jobs.show');
});
